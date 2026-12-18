<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\DisciplineRecord;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(string $name, string $nisn, SchoolClass $class): Student
    {
        return Student::create([
            'nisn' => $nisn,
            'nis' => 'NIS-'.$nisn,
            'gender' => 'L',
            'name' => $name,
            'class_id' => $class->id,
            'is_active' => true,
        ]);
    }

    public function test_parent_can_only_open_the_linked_student_profile(): void
    {
        $year = AcademicYear::create(['name' => '2026/2027', 'is_active' => true]);
        $class = SchoolClass::create(['grade_level' => 4, 'name' => '4A', 'academic_year_id' => $year->id, 'is_active' => true]);
        $own = $this->createStudent('Siswa A', '0000000001', $class);
        $other = $this->createStudent('Siswa B', '0000000002', $class);

        $parent = User::create([
            'name' => 'Orang Tua A',
            'username' => $own->nisn,
            'password' => $own->nisn,
            'role' => User::ROLE_STUDENT_PARENT,
            'student_id' => $own->id,
            'is_active' => true,
        ]);

        $this->actingAs($parent)->get(route('students.show', $own))->assertOk();
        $this->actingAs($parent)->get(route('students.show', $other))->assertForbidden();
    }

    public function test_homeroom_teacher_is_limited_to_assigned_classes(): void
    {
        $year = AcademicYear::create(['name' => '2026/2027', 'is_active' => true]);
        $classA = SchoolClass::create(['grade_level' => 4, 'name' => '4A', 'academic_year_id' => $year->id, 'is_active' => true]);
        $classB = SchoolClass::create(['grade_level' => 4, 'name' => '4B', 'academic_year_id' => $year->id, 'is_active' => true]);
        $studentA = $this->createStudent('Siswa A', '0000000003', $classA);
        $studentB = $this->createStudent('Siswa B', '0000000004', $classB);

        $teacher = User::create([
            'name' => 'Wali Kelas 4A',
            'username' => 'wali4a',
            'password' => 'kata-sandi-uji',
            'role' => User::ROLE_WALI_KELAS,
            'is_active' => true,
        ]);
        $teacher->assignedClasses()->attach($classA->id, ['academic_year_id' => $year->id]);

        $this->actingAs($teacher)->get(route('students.show', $studentA))->assertOk();
        $this->actingAs($teacher)->get(route('students.show', $studentB))->assertForbidden();
        $this->actingAs($teacher)->get(route('students.edit', $studentB))->assertForbidden();
    }

    public function test_duty_teacher_can_record_discipline_but_cannot_browse_student_profiles(): void
    {
        $year = AcademicYear::create(['name' => '2026/2027', 'is_active' => true]);
        $class = SchoolClass::create(['grade_level' => 5, 'name' => '5A', 'academic_year_id' => $year->id, 'is_active' => true]);
        $student = $this->createStudent('Siswa Piket', '0000000005', $class);

        $piket = User::create([
            'name' => 'Guru Piket Bersama',
            'username' => 'piket',
            'password' => 'kata-sandi-uji',
            'role' => User::ROLE_GURU_PIKET,
            'is_active' => true,
        ]);

        $this->actingAs($piket)->get(route('students.index'))->assertForbidden();
        $this->actingAs($piket)->get(route('students.show', $student))->assertForbidden();

        $response = $this->actingAs($piket)->post(route('discipline.store'), [
            'student_id' => $student->id,
            'severity' => 'Ringan',
            'description' => 'Terlambat masuk kelas.',
        ]);

        $response->assertRedirect(route('discipline.index'));
        $this->assertDatabaseHas('discipline_records', [
            'student_id' => $student->id,
            'recorded_by' => $piket->id,
            'description' => 'Terlambat masuk kelas.',
        ]);

        $record = DisciplineRecord::where('student_id', $student->id)->firstOrFail();
        $this->assertNotNull($record->incident_date);

        $this->actingAs($piket)->delete(route('discipline.destroy', $record))->assertForbidden();
    }


    public function test_homeroom_teacher_can_edit_only_own_discipline_records_and_cannot_delete(): void
    {
        $year = AcademicYear::create(['name' => '2026/2027', 'is_active' => true]);
        $class = SchoolClass::create(['grade_level' => 6, 'name' => '6A', 'academic_year_id' => $year->id, 'is_active' => true]);
        $student = $this->createStudent('Siswa Wali', '0000000006', $class);

        $teacher = User::create([
            'name' => 'Wali Kelas 6A',
            'username' => 'wali6a',
            'password' => 'kata-sandi-uji',
            'role' => User::ROLE_WALI_KELAS,
            'is_active' => true,
        ]);
        $teacher->assignedClasses()->attach($class->id, ['academic_year_id' => $year->id]);

        $otherUser = User::create([
            'name' => 'Guru Piket Lain',
            'username' => 'piket-lain',
            'password' => 'kata-sandi-uji',
            'role' => User::ROLE_GURU_PIKET,
            'is_active' => true,
        ]);

        $ownRecord = DisciplineRecord::create([
            'student_id' => $student->id,
            'class_name_snapshot' => $class->name,
            'incident_date' => now(),
            'severity' => 'Ringan',
            'description' => 'Catatan milik wali kelas.',
            'recorded_by' => $teacher->id,
            'status' => 'Belum Ditindaklanjuti',
        ]);
        $otherRecord = DisciplineRecord::create([
            'student_id' => $student->id,
            'class_name_snapshot' => $class->name,
            'incident_date' => now(),
            'severity' => 'Sedang',
            'description' => 'Catatan milik pengguna lain.',
            'recorded_by' => $otherUser->id,
            'status' => 'Belum Ditindaklanjuti',
        ]);

        $this->actingAs($teacher)->get(route('discipline.edit', $ownRecord))->assertOk();
        $this->actingAs($teacher)->get(route('discipline.edit', $otherRecord))->assertForbidden();
        $this->actingAs($teacher)->delete(route('discipline.destroy', $ownRecord))->assertForbidden();
    }

}
