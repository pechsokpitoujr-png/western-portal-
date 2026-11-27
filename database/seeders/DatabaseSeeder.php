<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\ClassPost;
use App\Models\Classwork;
use App\Models\Grade;
use App\Models\Holiday;
use App\Models\Major;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\ScheduleChange;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Turns the old data.js sample arrays into database rows.
 * Dates are relative to "today", so the demo always looks current.
 *
 * Demo logins:
 *   admin    / admin123
 *   teacher1 / teacher123   (Ya YuEol)   ... teacher2 .. teacher6
 *   student1 / student123   (Noem MengHeang)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42);
        $today = Carbon::today();
        $monday = $today->copy()->startOfWeek(Carbon::MONDAY);
        $day = fn (int $n) => $today->copy()->addDays($n);
        $weekDate = fn (int $week, int $d) => $monday->copy()->addWeeks($week)->addDays($d - 1);

        // ---------------- majors ----------------
        $majors = [];
        foreach (['Computer Science', 'Business Administration', 'Creative Art and Design', 'Accounting', 'Management', 'English For Communication', 'Law'] as $name) {
            $majors[$name] = Major::create(['name' => $name]);
        }
        $cs = $majors['Computer Science'];
        $ba = $majors['Business Administration'];

        // ---------------- rooms ----------------
        $rooms = [];
        foreach ([
            ['MF-06', 'Floor 2', 40, true, true], ['MF-02', 'Floor 1', 35, true, false],
            ['Lab 3', 'Floor 3', 30, true, true], ['MF-01', 'Floor 1', 30, false, false],
        ] as [$code, $floor, $seats, $open, $ac]) {
            $rooms[$code] = Room::create(['code' => $code, 'floor' => $floor, 'seats' => $seats, 'is_open' => $open, 'ac_on' => $ac]);
        }
        $roomOf = fn (string $label) => $rooms[str_replace('Room MF - ', 'MF-', $label)] ?? null;

        // ---------------- admin ----------------
        User::create(['name' => 'Administrator', 'username' => 'admin', 'email' => 'admin@school.test', 'password' => 'admin123', 'role' => 'admin']);

        // ---------------- teachers ----------------
        $teachers = [];
        foreach ([
            't1' => ['T001', 'Ya YuEol', 'YaYoEol@gmail.com', 'Computer Science', 'MF-06'],
            't2' => ['T002', 'Chhay Buntha', 'chhay.buntha@example.com', 'Computer Science', 'MF-06'],
            't3' => ['T003', 'Chenda', 'chenda@example.com', 'Business Administration', 'MF-02'],
            't4' => ['T004', 'Lim Sokunthea', 'lim.sokunthea@example.com', 'Computer Science', 'Lab 3'],
            't5' => ['T005', 'Heng Maly', 'heng.maly@example.com', 'Business Administration', 'MF-02'],
            't6' => ['T006', 'Sok Vibol', 'sok.vibol@example.com', 'Computer Science', 'MF-01'],
        ] as $key => [$code, $name, $email, $dept, $room]) {
            $user = User::create([
                'name' => $name, 'username' => 'teacher' . substr($key, 1), 'email' => $email,
                'password' => 'teacher123', 'role' => 'teacher',
            ]);
            $teachers[$key] = Teacher::create([
                'user_id' => $user->id, 'teacher_code' => $code, 'department' => $dept,
                'phone' => '012 ' . mt_rand(100, 999) . ' ' . mt_rand(100, 999), 'room' => $room,
            ]);
        }

        // ---------------- subjects ----------------
        $subjects = [];
        foreach ([
            // Term 2 (current) - linked to classes below
            ['PHP01', 'PHP', $cs, 't1'], ['C#003', 'C#', $cs, 't1'], ['Network02', 'Network', $cs, 't2'],
            ['WEB01', 'Web Design', $cs, 't4'], ['OB01', 'OB (Organizational Behavior)', $ba, 't3'], ['EN02', 'Business English', $ba, 't5'],
            // Term 1 (finished)
            ['CS101', 'Programming Fundamentals', $cs, 't1'], ['CS102', 'Database Fundamentals', $cs, 't2'],
            ['CS103', 'HTML & CSS Basics', $cs, 't4'], ['CS104', 'Computer Networks I', $cs, 't2'], ['CS105', 'Discrete Mathematics', $cs, 't6'],
            ['BA101', 'Principles of Management', $ba, 't3'], ['BA102', 'Business Mathematics', $ba, 't6'], ['BA103', 'English for Business I', $ba, 't5'],
        ] as [$code, $name, $major, $t]) {
            $subjects[$code] = Subject::create([
                'code' => $code, 'name' => $name, 'major_id' => $major->id, 'credit_hours' => 45, 'teacher_id' => $teachers[$t]->id,
            ]);
        }

        // ---------------- classes ----------------
        $classDefs = [
            'php'     => ['PHP Class', 'PHP01', 'CS-Y3-A', $cs, 't1', 'MF-06', '#4361EC', 'fa-brands fa-php', 26, 'PHP01', 9],
            'csharp'  => ['C# Class', 'C#003', 'CS-Y3-A', $cs, 't1', 'MF-06', '#8B5CF6', 'fa-solid fa-code', 24, 'C#003', 7],
            'network' => ['Network Class', 'Network02', 'CS-Y3-A', $cs, 't2', 'MF-06', '#35B779', 'fa-solid fa-network-wired', 22, 'Network02', 8],
            'web'     => ['Web Design Class', 'WEB01', 'CS-Y3-A', $cs, 't4', 'Lab 3', '#F28C4B', 'fa-solid fa-palette', 28, 'WEB01', 10],
            'ob'      => ['OB Class', 'OB01', 'BA-Y3-B', $ba, 't3', 'MF-02', '#EC4899', 'fa-solid fa-people-group', 29, 'OB01', 6],
            'english' => ['Business English Class', 'EN02', 'BA-Y3-B', $ba, 't5', 'MF-02', '#0EA5E9', 'fa-solid fa-language', 27, 'EN02', 11],
        ];
        $classes = [];
        $sizes = [];
        foreach ($classDefs as $key => [$name, $code, $section, $major, $t, $room, $color, $icon, $size, $subj, $done]) {
            $classes[$key] = SchoolClass::create([
                'name' => $name, 'code' => $code, 'section' => $section, 'major_id' => $major->id,
                'room_id' => $rooms[$room]->id, 'teacher_id' => $teachers[$t]->id, 'subject_id' => $subjects[$subj]->id,
                'color' => $color, 'icon' => $icon, 'lessons_total' => 20, 'lessons_done' => $done,
            ]);
            $sizes[$key] = $size;
        }

        // ---------------- students ----------------
        $demoUser = User::create(['name' => 'Noem MengHeang', 'username' => 'student1', 'email' => 'student1@school.test', 'password' => 'student123', 'role' => 'student']);
        $demo = Student::create(['user_id' => $demoUser->id, 'student_code' => 'S001', 'major_id' => $cs->id, 'phone' => '012 345 678']);
        $demo->classes()->sync(collect($classes)->pluck('id'));

        $pool = ['Pech Sokpitou', 'Ry SovanRatanak', 'Noun ChanMony', 'Sok Dara', 'Chea Sreyneang', 'Heng Vannak', 'Lim Sophea', 'Kim Rithy', 'Meas Sokha', 'Srey Pich',
            'Tep Vichet', 'Ouk Channary', 'Chan Dararith', 'Phal Sovann', 'Keo Bopha', 'Yem Rattanak', 'Seng Kunthea', 'Vong Sambath', 'Neang Socheata', 'Hun Piseth',
            'Pov Chantha', 'Sam Veasna', 'Ly Sreypov', 'Touch Samnang', 'Khun Maly', 'Roeun Vichea', 'Thong Sothea', 'Bun Rithea', 'Mao Sreyleak', 'Kong Visal'];

        $poolStudents = [];
        foreach ($pool as $i => $name) {
            $n = $i + 2;
            $u = User::create([
                'name' => $name, 'username' => 'student' . $n, 'email' => Str::slug($name, '.') . '@student.test',
                'password' => 'student123', 'role' => 'student',
            ]);
            $poolStudents[$i] = Student::create([
                'user_id' => $u->id, 'student_code' => 'S' . str_pad((string) $n, 3, '0', STR_PAD_LEFT),
                'major_id' => ($i % 2 === 0 ? $cs : $ba)->id, 'phone' => '010 ' . mt_rand(100, 999) . ' ' . mt_rand(100, 999),
                'status' => $i % 11 === 10 ? 'Inactive' : 'Active',
            ]);
        }

        $ci = 0;
        foreach ($classes as $key => $class) {
            $ids = [$demo->id];
            for ($i = 0; $i < $sizes[$key] - 1; $i++) {
                $ids[] = $poolStudents[($ci * 3 + $i) % count($pool)]->id;
            }
            $class->students()->sync(array_unique($ids));
            $ci++;
        }

        // ---------------- weekly schedule ----------------
        foreach ([
            ['php', 1, '08:00', '11:00', 'MF-06'], ['english', 1, '13:00', '15:00', 'MF-02'],
            ['csharp', 2, '08:00', '11:00', 'MF-06'], ['web', 2, '13:00', '16:00', 'Lab 3'],
            ['network', 3, '08:00', '11:00', 'MF-06'], ['ob', 3, '13:00', '16:00', 'MF-02'],
            ['web', 4, '08:00', '11:00', 'Lab 3'], ['english', 4, '13:00', '15:00', 'MF-02'],
            ['php', 5, '08:00', '11:00', 'MF-06'], ['csharp', 5, '13:00', '16:00', 'MF-06'],
        ] as [$k, $d, $start, $end, $room]) {
            Schedule::create(['school_class_id' => $classes[$k]->id, 'day' => $d, 'start_time' => $start, 'end_time' => $end, 'room_id' => $rooms[$room]->id]);
        }

        ScheduleChange::create(['school_class_id' => $classes['csharp']->id, 'type' => 'cancel', 'date' => $weekDate(0, 2), 'note' => 'Teacher is on sick leave.']);
        ScheduleChange::create(['school_class_id' => $classes['network']->id, 'type' => 'cancel', 'date' => $weekDate(0, 3), 'note' => 'Teacher is attending a training session.']);
        ScheduleChange::create([
            'school_class_id' => $classes['csharp']->id, 'type' => 'makeup', 'date' => $weekDate(0, 6),
            'start_time' => '08:00', 'end_time' => '11:00', 'room_id' => $rooms['MF-06']->id, 'note' => 'Makeup for the cancelled Tuesday class.',
        ]);
        Holiday::create(['date' => $weekDate(1, 1), 'name' => 'Public Holiday']);

        // ---------------- classwork (posted / due are day offsets from today) ----------------
        $work = [
            'php' => [
                ['Week 9 - Sessions & Cookies', 'Login system with sessions', 'assignment', -1, 9, 30, 'Build a login and logout system using PHP sessions. Protect at least two pages so only logged-in users can open them.'],
                ['Week 9 - Sessions & Cookies', 'Quiz: Sessions & Cookies', 'quiz', 0, 7, 10, '10 multiple-choice questions about sessions, cookies and security basics.'],
                ['Week 8 - Forms & Validation', 'Registration form with validation', 'assignment', -5, 2, 20, 'Build a registration form (name, email, password). Validate on the server and show clear error messages.'],
                ['Week 8 - Forms & Validation', 'Slides: Form handling and $_POST', 'material', -7, null, null, 'Lecture slides from Week 8. Read them before attempting the registration form assignment.'],
                ['Week 7 - MySQL & PDO', 'CRUD with PDO', 'assignment', -14, -6, 20, 'Create, read, update and delete student records using PDO prepared statements.'],
            ],
            'csharp' => [
                ['Collections & LINQ', 'Student record manager (console)', 'assignment', -2, 12, 40, 'Create a console app that stores students in a List and lets the user add, search and remove records.'],
                ['Collections & LINQ', 'Quiz: LINQ basics', 'quiz', 0, 4, 10, 'Short quiz on Where, Select, OrderBy and FirstOrDefault.'],
                ['OOP Fundamentals', 'Inheritance & polymorphism exercises', 'assignment', -6, 1, 20, 'Complete the five exercises in the handout. Each must include a base class and a derived class.'],
                ['OOP Fundamentals', 'Reading: Interfaces vs abstract classes', 'material', -6, null, null, 'Short reading explaining when to choose an interface and when to choose an abstract class.'],
            ],
            'network' => [
                ['Routing', 'Packet Tracer lab: static routing', 'assignment', -1, 10, 30, 'Configure static routes between three routers and verify connectivity with ping.'],
                ['Routing', 'Midterm review quiz', 'quiz', 0, 8, 10, 'Practice quiz to prepare for the midterm exam.'],
                ['IP Addressing & Subnetting', 'Subnetting worksheet', 'assignment', -4, 3, 20, 'Solve all 12 subnetting problems. Show your working for each answer.'],
                ['IP Addressing & Subnetting', 'Cheat sheet: CIDR table', 'material', -4, null, null, 'A one-page CIDR and subnet mask reference you can use while solving the worksheet.'],
            ],
            'web' => [
                ['Design Principles', 'Color palette & typography study', 'assignment', -3, 7, 20, 'Choose a brand, build a color palette and pick two fonts. Present them on one page.'],
                ['Design Principles', 'Quiz: Design basics', 'quiz', -1, 2, 10, 'Quiz covering contrast, alignment, hierarchy and spacing.'],
                ['Layout with Flexbox & Grid', 'Responsive landing page', 'assignment', -8, 5, 30, 'Build a responsive landing page using only HTML and CSS. It must work on phone, tablet and desktop.'],
                ['Layout with Flexbox & Grid', 'Material: CSS Grid cheat sheet', 'material', -8, null, null, 'Quick reference for grid-template-columns, gap and common layout patterns.'],
            ],
            'ob' => [
                ['Teamwork', 'Group presentation outline', 'assignment', -2, 11, 30, "In your group, submit a one-page outline for your teamwork presentation including each member's role."],
                ['Motivation & Leadership', 'Case study: Leadership styles', 'assignment', -5, 4, 20, 'Read the case study and write a 400-word analysis of the leadership style used and its effect on the team.'],
                ['Motivation & Leadership', 'Reading: Maslow & Herzberg', 'material', -9, null, null, 'Reading about two classic motivation theories.'],
            ],
            'english' => [
                ['Presentations', 'Oral presentation: Company profile', 'assignment', -1, 13, 30, 'Prepare a 3-minute presentation introducing a company of your choice. Slides are required.'],
                ['Presentations', 'Vocabulary quiz: Unit 5', 'quiz', 0, 6, 10, 'Quiz on business vocabulary from Unit 5.'],
                ['Business Writing', 'Write a formal email', 'assignment', -3, 3, 10, 'Write a formal email requesting information from a supplier. Use the phrases from the phrase bank.'],
                ['Business Writing', 'Phrase bank: formal emails', 'material', -3, null, null, 'Useful openings, requests and closings for formal emails.'],
            ],
        ];
        foreach ($work as $key => $items) {
            foreach ($items as [$topic, $title, $type, $posted, $due, $points, $desc]) {
                Classwork::create([
                    'school_class_id' => $classes[$key]->id, 'topic' => $topic, 'title' => $title, 'type' => $type,
                    'posted_at' => $day($posted), 'due_at' => $due === null ? null : $day($due), 'points' => $points, 'description' => $desc,
                ]);
            }
        }

        // ---------------- stream posts ----------------
        foreach ([
            ['php', 'Please bring your laptops to the next class. We will review form validation together before the lab.', -2],
            ['php', 'The midterm will cover everything up to Week 9. Review your notes and the slides.', -4],
            ['csharp', 'Remember to install the latest Visual Studio before the next lesson.', -3],
            ['network', 'Packet Tracer is required for the next lab. Please install it at home if you can.', -2],
            ['web', 'Great work on the last assignment! Keep your pages responsive on mobile.', -4],
            ['ob', 'Groups for the teamwork presentation are final. Please meet with your group this week.', -3],
            ['english', 'We will practice presentations in the next class. Bring your slides if they are ready.', -2],
        ] as [$key, $text, $off]) {
            $post = new ClassPost(['school_class_id' => $classes[$key]->id, 'user_id' => $classes[$key]->teacher->user_id, 'text' => $text]);
            $post->created_at = $day($off)->setTime(9, 0);
            $post->save();
        }

        // ---------------- announcements ----------------
        foreach ([
            ['cancel', 'C# Class cancelled this Tuesday', 'Your C# teacher is on sick leave, so the Tuesday class is cancelled. A makeup class has been arranged for Saturday.', 'csharp', 0, $weekDate(0, 2), null, null, 'Ya YuEol'],
            ['makeup', 'C# makeup class on Saturday', 'Makeup class for the cancelled Tuesday lesson, 8:00 - 11:00 AM in Room MF - 06. Attendance will be recorded.', 'csharp', 0, $weekDate(0, 6), '08:00', 'Room MF - 06', 'Ya YuEol'],
            ['cancel', 'Network Class cancelled this Wednesday', 'The teacher is attending a training session. The makeup date will be announced later.', 'network', -1, $weekDate(0, 3), null, null, 'Chhay Buntha'],
            ['exam', 'PHP midterm exam', 'Midterm exam covering Weeks 1 - 9. Please arrive 15 minutes early and bring your student card.', 'php', -2, $day(9), '08:00', 'Room MF - 06', 'Ya YuEol'],
            ['exam', 'Network midterm exam', 'Written exam on IP addressing, subnetting and routing. Calculators are allowed.', 'network', -2, $day(10), '08:00', 'Room MF - 06', 'Chhay Buntha'],
            ['holiday', 'Public holiday - no classes', 'The university will be closed for the public holiday. All classes on this day are cancelled.', null, -3, $weekDate(1, 1), null, null, 'Administration'],
            ['general', 'Term registration opens soon', 'Registration for the next term will open soon. Check your academic record and clear any outstanding fees first.', null, -4, null, null, null, 'Administration'],
            ['general', 'Library hours extended during exams', 'The library will stay open until 8:00 PM during the midterm exam period.', null, -5, null, null, null, 'Administration'],
            ['exam', 'Business English speaking test', 'Short speaking test during class. Be ready to introduce yourself and talk about a company.', 'english', -6, $day(14), '13:00', 'Room MF - 02', 'Heng Maly'],
        ] as [$cat, $title, $body, $classKey, $off, $event, $time, $room, $author]) {
            $a = new Announcement([
                'category' => $cat, 'title' => $title, 'body' => $body,
                'school_class_id' => $classKey ? $classes[$classKey]->id : null,
                'event_date' => $event, 'event_time' => $time, 'room' => $room, 'author_name' => $author,
            ]);
            $a->created_at = $day($off)->setTime(10, 0);
            $a->save();
        }

        // ---------------- grades ----------------
        // Demo student: full history (att /10, asg /20, mid /30, fin /40; null = not graded yet)
        foreach ([
            ['Term 1', 'CS101', 9, 17, 25, 33], ['Term 1', 'CS102', 10, 18, 24, 31], ['Term 1', 'CS103', 10, 19, 27, 36],
            ['Term 1', 'CS104', 8, 15, 21, 30], ['Term 1', 'CS105', 9, 14, 18, 26],
            ['Term 1', 'BA101', 9, 16, 24, 31], ['Term 1', 'BA102', 7, 14, 20, 26], ['Term 1', 'BA103', 10, 18, 26, 35],
            ['Term 2', 'PHP01', 9, 18, null, null], ['Term 2', 'C#003', 8, 16, null, null],
            ['Term 2', 'Network02', 10, 17, null, null], ['Term 2', 'WEB01', 9, 19, null, null],
            ['Term 2', 'OB01', 10, 17, null, null], ['Term 2', 'EN02', 9, 18, null, null],
        ] as [$term, $code, $att, $asg, $mid, $fin]) {
            Grade::create([
                'student_id' => $demo->id, 'subject_id' => $subjects[$code]->id, 'term' => $term,
                'attendance' => $att, 'assignment' => $asg, 'midterm' => $mid, 'final' => $fin,
            ]);
        }

        // Everyone else: current-term attendance + assignment so teachers have rows to finish
        foreach ($classes as $class) {
            foreach ($class->students as $student) {
                if ($student->id === $demo->id) continue;
                Grade::firstOrCreate(
                    ['student_id' => $student->id, 'subject_id' => $class->subject_id, 'term' => Grade::CURRENT_TERM],
                    ['attendance' => mt_rand(7, 10), 'assignment' => mt_rand(12, 19)]
                );
            }
        }

        // ---------------- a few to-do items for the demo student ----------------
        foreach ([
            ['Finish PHP login assignment', -1, '17:00', false], ['Review Network subnetting notes', 0, '20:00', false],
            ['Prepare slides for English presentation', 2, null, false], ['Submit C# inheritance exercises', 1, '09:00', false],
            ['Buy printer paper', -2, null, true],
        ] as [$title, $off, $time, $done]) {
            $demoUser->todos()->create(['title' => $title, 'date' => $day($off), 'time' => $time, 'done' => $done]);
        }
    }
}
