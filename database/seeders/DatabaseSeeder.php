<?php

namespace Database\Seeders;

use App\Models\AcademicClass;
use App\Models\Attendance;
use App\Models\Batch;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Invoice;
use App\Models\Mark;
use App\Models\Payment;
use App\Models\Role;
use App\Models\RoutineSlot;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private $grades;

    public function run(): void
    {
        $this->seedRoles();
        $this->seedUsers();
        $this->seedSettings();
        $this->seedGrades();
        $this->grades = Grade::orderByDesc('min_percentage')->get();
        $this->seedTeachers();
        $this->seedAcademics();
        $this->seedRoutine();
        $this->seedActivity();
    }

    private function seedRoles(): void
    {
        $roles = [
            ['Administrator', 'admin', 'Full system access', ['*'], true],
            ['Teacher', 'teacher', 'Academics, attendance, marks & SMS', [
                'students.view', 'attendance.manage', 'exams.manage', 'reportcards.view',
                'routines.view', 'sms.manage',
            ], true],
            ['Accountant', 'accountant', 'Fees, payments & reminders', [
                'students.view', 'fees.manage', 'payments.manage', 'reportcards.view',
                'routines.view', 'sms.manage',
            ], true],
        ];

        foreach ($roles as [$name, $slug, $desc, $perms, $system]) {
            Role::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $desc,
                'permissions' => $perms,
                'is_system' => $system,
            ]);
        }
    }

    private function seedUsers(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $teacherRole = Role::where('slug', 'teacher')->first();
        $accountantRole = Role::where('slug', 'accountant')->first();

        User::updateOrCreate(['email' => 'admin@coaching.test'], [
            'name' => 'Administrator', 'password' => Hash::make('password'),
            'role' => 'admin', 'role_id' => $adminRole->id, 'phone' => '01700000000', 'is_active' => true,
        ]);
        User::updateOrCreate(['email' => 'teacher@coaching.test'], [
            'name' => 'Rafiqul Islam', 'password' => Hash::make('password'),
            'role' => 'teacher', 'role_id' => $teacherRole->id, 'phone' => '01700000001', 'is_active' => true,
            'designation' => 'Senior Teacher', 'qualification' => 'M.Sc. in Mathematics', 'joining_date' => '2021-01-10',
        ]);
        User::updateOrCreate(['email' => 'accountant@coaching.test'], [
            'name' => 'Nasrin Akter', 'password' => Hash::make('password'),
            'role' => 'accountant', 'role_id' => $accountantRole->id, 'phone' => '01700000002', 'is_active' => true,
        ]);
    }

    private function seedSettings(): void
    {
        $defaults = [
            'institute_name' => 'Bright Future Coaching Center',
            'institute_name_bn' => 'ব্রাইট ফিউচার কোচিং সেন্টার',
            'institute_address' => 'House 12, Road 4, Dhanmondi, Dhaka',
            'institute_phone' => '01700000000',
            'theme_color' => '#0F3040',
            'sms_token' => '',
            'currency' => 'BDT',
            'currency_symbol' => '৳',
            'sms_template_quiz' => 'প্রিয় অভিভাবক, {student} {exam} ({subject}) পরীক্ষায় {total} এর মধ্যে {marks} নম্বর পেয়েছে। - {institute}',
            'sms_template_fee' => 'প্রিয় অভিভাবক, {student} এর {currency}{due} টাকা ফি বকেয়া রয়েছে। অনুগ্রহ করে {due_date} তারিখের মধ্যে পরিশোধ করুন। - {institute}',
            'sms_template_attendance' => 'প্রিয় অভিভাবক, {student} {date} তারিখে {status} ছিল। - {institute}',
            'sms_template_payment' => '{student} এর জন্য {currency}{amount} টাকা গৃহীত হয়েছে। বকেয়া: {currency}{due}। রসিদ নং: {receipt}। ধন্যবাদ। - {institute}',
            'sms_template_admission' => 'স্বাগতম! {student} (আইডি: {student_id}, রোল: {roll}) {class} শ্রেণিতে ভর্তি হয়েছে। - {institute}',
            'sms_enabled_quiz' => '1', 'sms_enabled_fee' => '1', 'sms_enabled_attendance' => '1',
            'sms_enabled_payment' => '1', 'sms_enabled_admission' => '1',
        ];
        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
        Setting::flushCache();
    }

    private function seedGrades(): void
    {
        if (Grade::count() > 0) {
            return;
        }
        $grades = [
            ['A+', 80, 100, 5.00, 'Excellent'], ['A', 70, 79.99, 4.00, 'Very Good'],
            ['A-', 60, 69.99, 3.50, 'Good'], ['B', 50, 59.99, 3.00, 'Satisfactory'],
            ['C', 40, 49.99, 2.00, 'Fair'], ['D', 33, 39.99, 1.00, 'Pass'], ['F', 0, 32.99, 0.00, 'Fail'],
        ];
        foreach ($grades as [$name, $min, $max, $gpa, $remark]) {
            Grade::create(compact('name') + ['min_percentage' => $min, 'max_percentage' => $max, 'gpa_point' => $gpa, 'remark' => $remark]);
        }
    }

    private function seedTeachers(): void
    {
        $teacherRole = Role::where('slug', 'teacher')->first();
        $teachers = [
            ['Kamrul Hasan', 'Physics Teacher', 'M.Sc. in Physics'],
            ['Sultana Razia', 'English Teacher', 'M.A. in English'],
            ['Abdul Karim', 'Chemistry Teacher', 'M.Sc. in Chemistry'],
            ['Farhana Yasmin', 'Math Teacher', 'B.Sc. in Mathematics'],
            ['Jahangir Alam', 'ICT Teacher', 'B.Sc. in CSE'],
        ];
        foreach ($teachers as $i => [$name, $desig, $qual]) {
            User::updateOrCreate(['email' => 'teacher'.($i + 1).'@coaching.test'], [
                'name' => $name, 'password' => Hash::make('password'),
                'role' => 'teacher', 'role_id' => $teacherRole->id,
                'phone' => '0171'.str_pad((string) (1000000 + $i), 7, '0', STR_PAD_LEFT),
                'designation' => $desig, 'qualification' => $qual,
                'joining_date' => now()->subMonths(rand(6, 40))->toDateString(), 'is_active' => true,
            ]);
        }
    }

    private function seedAcademics(): void
    {
        if (AcademicClass::count() > 0) {
            return;
        }

        $teachers = User::where('role', 'teacher')->pluck('id')->all();
        $classData = [
            ['Class 6', 'ষষ্ঠ শ্রেণি', 6, 1000],
            ['Class 7', 'সপ্তম শ্রেণি', 7, 1200],
            ['Class 8', 'অষ্টম শ্রেণি', 8, 1400],
            ['Class 9', 'নবম শ্রেণি', 9, 1600],
            ['Class 10', 'দশম শ্রেণি', 10, 1800],
            ['HSC 1st Year', 'একাদশ শ্রেণি', 11, 2200],
        ];
        $subjectNames = [
            ['Mathematics', 'গণিত'], ['Physics', 'পদার্থবিজ্ঞান'],
            ['Chemistry', 'রসায়ন'], ['English', 'ইংরেজি'], ['Biology', 'জীববিজ্ঞান'],
        ];

        foreach ($classData as $ci => [$name, $nameBn, $order, $fee]) {
            $class = AcademicClass::create([
                'name' => $name, 'name_bn' => $nameBn, 'numeric_order' => $order,
                'monthly_fee' => $fee, 'admission_fee' => 500, 'is_active' => true,
            ]);

            foreach ($subjectNames as [$sName, $sNameBn]) {
                Subject::create([
                    'academic_class_id' => $class->id, 'teacher_id' => $teachers[array_rand($teachers)],
                    'name' => $sName, 'name_bn' => $sNameBn, 'full_marks' => 100, 'pass_marks' => 33, 'is_active' => true,
                ]);
            }

            foreach ([['Morning Batch', 'সকালের ব্যাচ', '8:00 - 10:00 AM'], ['Evening Batch', 'বিকেলের ব্যাচ', '4:00 - 6:00 PM']] as $bi => [$bn, $bnBn, $slot]) {
                Batch::create([
                    'academic_class_id' => $class->id, 'teacher_id' => $teachers[array_rand($teachers)],
                    'name' => $bn, 'name_bn' => $bnBn, 'time_slot' => $slot,
                    'days' => 'Sat, Mon, Wed', 'room' => 'Room '.($ci + 1).chr(65 + $bi), 'capacity' => 40, 'is_active' => true,
                ]);
            }

            // 8 students per class.
            $batches = $class->batches()->pluck('id')->all();
            for ($i = 1; $i <= 8; $i++) {
                $seq = str_pad((string) ($ci * 8 + $i), 4, '0', STR_PAD_LEFT);
                $gender = fake()->randomElement(['male', 'female']);
                $student = $this->bdName($gender);
                $father = $this->bdName('male');

                Student::create([
                    'student_id' => 'STD-2025-'.$seq,
                    'name' => $student['en'],
                    'name_bn' => $student['bn'],
                    'roll' => (string) $i,
                    'academic_class_id' => $class->id,
                    'batch_id' => $batches[array_rand($batches)],
                    'gender' => $gender,
                    'dob' => fake()->dateTimeBetween('-18 years', '-10 years')->format('Y-m-d'),
                    'blood_group' => fake()->randomElement(['A+', 'B+', 'O+', 'AB+', 'A-', 'O-']),
                    'phone' => '018'.fake()->numerify('########'),
                    'guardian_name' => $father['en'],
                    'guardian_name_bn' => $father['bn'],
                    'guardian_relation' => 'Father',
                    'guardian_phone' => '017'.fake()->numerify('########'),
                    'address' => $this->bdArea(),
                    'admission_date' => now()->subMonths(rand(1, 10))->toDateString(),
                    'status' => fake()->boolean(92) ? 'active' : 'inactive',
                ]);
            }
        }
    }

    /**
     * Build a demo weekly routine that is conflict-free by construction:
     * in any (day, period) each class contributes exactly one batch, each
     * batch keeps its own room, and teachers are indexed by class so no two
     * concurrent slots share one.
     */
    private function seedRoutine(): void
    {
        if (RoutineSlot::count() > 0) {
            return;
        }

        $classes = AcademicClass::orderBy('numeric_order')->get();
        $teachers = User::where('role', 'teacher')->orderBy('id')->pluck('id')->all();

        if ($classes->isEmpty() || count($teachers) < $classes->count()) {
            return;
        }

        // Morning batches sit on Sat/Mon/Wed, evening batches on Sun/Tue/Thu.
        $schedule = [
            0 => ['days' => [6, 1, 3], 'periods' => [['08:00:00', '09:00:00'], ['09:00:00', '10:00:00']]],
            1 => ['days' => [0, 2, 4], 'periods' => [['16:00:00', '17:00:00'], ['17:00:00', '18:00:00']]],
        ];

        foreach ($classes as $ci => $class) {
            $subjects = $class->subjects()->orderBy('id')->get();
            $batches = $class->batches()->orderBy('id')->get()->values();

            if ($subjects->isEmpty() || $batches->isEmpty()) {
                continue;
            }

            foreach ($batches as $bi => $batch) {
                $plan = $schedule[$bi] ?? $schedule[0];

                foreach ($plan['days'] as $di => $day) {
                    foreach ($plan['periods'] as $pi => [$start, $end]) {
                        // Rotate so each batch works through its whole subject list.
                        $subject = $subjects[($ci + $di * 2 + $pi) % $subjects->count()];

                        RoutineSlot::create([
                            'academic_class_id' => $class->id,
                            'batch_id' => $batch->id,
                            'subject_id' => $subject->id,
                            'teacher_id' => $teachers[$ci % count($teachers)],
                            'day_of_week' => $day,
                            'start_time' => $start,
                            'end_time' => $end,
                            'room' => $batch->room,
                            'is_active' => true,
                        ]);
                    }
                }
            }
        }
    }

    private function seedActivity(): void
    {
        if (Invoice::count() > 0) {
            return;
        }

        $students = Student::with('academicClass')->where('status', 'active')->get();
        $accountant = User::where('role', 'accountant')->first();
        $admin = User::where('role', 'admin')->first();
        $invSeq = 0;
        $rcpSeq = 0;

        // Invoices + payments for the last 3 months.
        foreach ($students as $student) {
            for ($m = 2; $m >= 0; $m--) {
                $date = now()->subMonths($m);
                $fee = $student->effectiveMonthlyFee();
                if ($fee <= 0) {
                    continue;
                }
                $invoice = Invoice::create([
                    'invoice_no' => 'INV-'.$date->format('Ym').'-'.str_pad((string) (++$invSeq), 4, '0', STR_PAD_LEFT),
                    'student_id' => $student->id,
                    'title' => 'Monthly Fee - '.$date->format('F Y'),
                    'period_month' => $date->month, 'period_year' => $date->year,
                    'amount' => $fee, 'net_amount' => $fee,
                    'due_date' => $date->copy()->day(10)->toDateString(),
                    'created_by' => $accountant?->id,
                ]);

                // Older months mostly paid; current month ~half paid.
                $shouldPay = $m > 0 ? fake()->boolean(85) : fake()->boolean(45);
                if ($shouldPay) {
                    Payment::create([
                        'receipt_no' => 'RCP-'.$date->format('Ym').'-'.str_pad((string) (++$rcpSeq), 4, '0', STR_PAD_LEFT),
                        'invoice_id' => $invoice->id, 'student_id' => $student->id,
                        'amount' => $fee, 'method' => fake()->randomElement(['cash', 'bkash', 'nagad', 'bank']),
                        'paid_on' => $date->copy()->day(rand(3, 12))->toDateString(),
                        'received_by' => $accountant?->id, 'sms_sent' => true,
                    ]);
                    $invoice->recalculate();
                }
            }
        }

        // Exams (a quiz + a term exam) per class, with marks.
        foreach (AcademicClass::with('subjects')->get() as $class) {
            $classStudents = $students->where('academic_class_id', $class->id);
            if ($classStudents->isEmpty()) {
                continue;
            }

            // Quiz — single subject.
            $quizSubject = $class->subjects->first();
            if ($quizSubject) {
                $quiz = Exam::create([
                    'name' => 'Weekly Quiz - '.$quizSubject->name,
                    'name_bn' => 'সাপ্তাহিক কুইজ - '.($quizSubject->name_bn ?: $quizSubject->name),
                    'type' => 'quiz',
                    'academic_class_id' => $class->id, 'exam_date' => now()->subDays(12)->toDateString(),
                    'is_published' => true, 'marks_sms_sent' => true, 'created_by' => $admin?->id,
                ]);
                $es = $quiz->examSubjects()->create(['subject_id' => $quizSubject->id, 'full_marks' => 20, 'pass_marks' => 8]);
                foreach ($classStudents as $s) {
                    $this->makeMark($quiz->id, $es->id, $s->id, 20);
                }
            }

            // Term exam — all subjects.
            $term = Exam::create([
                'name' => 'First Term Examination', 'name_bn' => 'প্রথম সাময়িক পরীক্ষা', 'type' => 'term',
                'academic_class_id' => $class->id, 'exam_date' => now()->subDays(30)->toDateString(),
                'is_published' => true, 'created_by' => $admin?->id,
            ]);
            foreach ($class->subjects as $subject) {
                $es = $term->examSubjects()->create(['subject_id' => $subject->id, 'full_marks' => 100, 'pass_marks' => 33]);
                foreach ($classStudents as $s) {
                    $this->makeMark($term->id, $es->id, $s->id, 100);
                }
            }
        }

        // Attendance for the last 5 working days.
        $teacher = User::where('role', 'teacher')->first();
        for ($d = 1; $d <= 5; $d++) {
            $date = now()->subDays($d)->toDateString();
            foreach ($students as $s) {
                Attendance::create([
                    'student_id' => $s->id, 'batch_id' => $s->batch_id, 'date' => $date,
                    'status' => fake()->randomElement(['present', 'present', 'present', 'present', 'absent', 'late']),
                    'marked_by' => $teacher?->id,
                ]);
            }
        }

        // Sample SMS logs (Bangla).
        $institute = Setting::get('institute_name_bn') ?: Setting::get('institute_name');
        foreach ($students->take(15) as $s) {
            SmsLog::create([
                'recipient' => '88'.$s->guardian_phone, 'type' => fake()->randomElement(['fee', 'quiz', 'attendance']),
                'message' => 'প্রিয় অভিভাবক, '.$s->bnName().' সম্পর্কিত একটি বিজ্ঞপ্তি। - '.$institute,
                'status' => fake()->boolean(90) ? 'sent' : 'failed', 'sms_count' => 2,
                'student_id' => $s->id, 'sent_by' => $admin?->id,
            ]);
        }
    }

    /**
     * Generate a Bangladeshi full name in English + Bangla.
     *
     * @return array{en: string, bn: string}
     */
    private function bdName(string $gender): array
    {
        $male = [
            ['Abdullah', 'আব্দুল্লাহ'], ['Rahim', 'রহিম'], ['Sakib', 'সাকিব'], ['Tanvir', 'তানভীর'],
            ['Rakibul', 'রাকিবুল'], ['Imran', 'ইমরান'], ['Nayeem', 'নাঈম'], ['Fahim', 'ফাহিম'],
            ['Sadman', 'সাদমান'], ['Arif', 'আরিফ'], ['Hasan', 'হাসান'], ['Rifat', 'রিফাত'],
            ['Jubayer', 'জুবায়ের'], ['Mahmudul', 'মাহমুদুল'], ['Shakil', 'শাকিল'], ['Tahsin', 'তাহসিন'],
            ['Sabbir', 'সাব্বির'], ['Naimur', 'নাইমুর'], ['Ashraful', 'আশরাফুল'], ['Mehedi', 'মেহেদী'],
        ];
        $female = [
            ['Ayesha', 'আয়েশা'], ['Fatema', 'ফাতেমা'], ['Sumaiya', 'সুমাইয়া'], ['Nusrat', 'নুসরাত'],
            ['Tania', 'তানিয়া'], ['Jannatul', 'জান্নাতুল'], ['Sadia', 'সাদিয়া'], ['Tasnim', 'তাসনিম'],
            ['Lamia', 'লামিয়া'], ['Nabila', 'নাবিলা'], ['Farhana', 'ফারহানা'], ['Maliha', 'মালিহা'],
            ['Sharmin', 'শারমিন'], ['Ishrat', 'ইশরাত'], ['Anika', 'আনিকা'], ['Mim', 'মিম'],
            ['Sumona', 'সুমনা'], ['Rima', 'রিমা'], ['Tabassum', 'তাবাসসুম'], ['Israt', 'ইসরাত'],
        ];
        $surnames = [
            ['Islam', 'ইসলাম'], ['Ahmed', 'আহমেদ'], ['Hossain', 'হোসেন'], ['Rahman', 'রহমান'],
            ['Khan', 'খান'], ['Chowdhury', 'চৌধুরী'], ['Uddin', 'উদ্দিন'], ['Alam', 'আলম'],
            ['Sarkar', 'সরকার'], ['Haque', 'হক'], ['Sheikh', 'শেখ'], ['Molla', 'মোল্লা'], ['Talukder', 'তালুকদার'],
        ];

        $first = ($gender === 'female' ? $female : $male)[array_rand($gender === 'female' ? $female : $male)];
        $last = $surnames[array_rand($surnames)];

        return ['en' => $first[0].' '.$last[0], 'bn' => $first[1].' '.$last[1]];
    }

    private function bdArea(): string
    {
        return fake()->randomElement([
            'Dhanmondi, Dhaka', 'Mirpur, Dhaka', 'Uttara, Dhaka', 'Mohammadpur, Dhaka',
            'Gulshan, Dhaka', 'Bashundhara, Dhaka', 'Agrabad, Chittagong', 'Nasirabad, Chittagong',
            'Zindabazar, Sylhet', 'Boalia, Rajshahi', 'Sonadanga, Khulna', 'Kotwali, Barishal',
        ]);
    }

    private function makeMark(int $examId, int $examSubjectId, int $studentId, float $full): void
    {
        $absent = fake()->boolean(5);
        $obtained = $absent ? 0 : round(fake()->numberBetween((int) ($full * 0.3), (int) $full) + (fake()->boolean() ? 0.5 : 0), 2);
        $percentage = $full > 0 ? $obtained / $full * 100 : 0;
        $grade = $absent ? null : $this->grades->first(fn ($g) => $percentage >= $g->min_percentage && $percentage <= $g->max_percentage);

        Mark::create([
            'exam_id' => $examId, 'exam_subject_id' => $examSubjectId, 'student_id' => $studentId,
            'obtained_marks' => $obtained, 'is_absent' => $absent,
            'grade' => $grade?->name, 'gpa_point' => $grade?->gpa_point,
        ]);
    }
}
