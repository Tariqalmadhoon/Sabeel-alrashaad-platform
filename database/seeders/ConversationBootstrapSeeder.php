<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Center;
use App\Models\Group;
use App\Models\Enrollment;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Message;

class ConversationBootstrapSeeder extends Seeder
{
    public function run(): void
    {
        // نختار منشئ افتراضي (أول أدمن، أو أول مستخدم)
        $creator = User::where('role', 'admin')->first() ?? User::first();
        if (! $creator) {
            $this->command->warn('لا يوجد مستخدمون لتهيئة القنوات.');
            return;
        }

        /**
         * 1) قناة المنصّة العامة (كل الأدوار)
         */
        $global = Conversation::firstOrCreate(
            [
                'title'      => 'قناة المنصة العامة',
                'type'       => 'group',
                'center_id'  => null,
                'group_id'   => null,
            ],
            [
                'created_by' => $creator->id,
            ]
        );

        // اشترك كل الأدوار المعتمدة
        User::whereIn('role', ['admin', 'supervisor', 'teacher', 'student'])
            ->pluck('id')->each(function ($uid) use ($global) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $global->id,
                    'user_id'         => $uid,
                ]);
            });

        Message::firstOrCreate(
            [
                'conversation_id' => $global->id,
                'user_id'         => $creator->id,
                'body'            => 'مرحبًا بالجميع! 🎉 هذه القناة العامة.',
            ],
            []
        );

        /**
         * 2) قنوات المراكز
         *   - تضيف المشرف (إن وُجد)
         *   - معلمي المجموعات التابعة للمركز
         *   - طلاب هذه المجموعات عبر جدول enrollments
         */
        Center::with('groups')->get()->each(function (Center $center) use ($creator) {

            $centerConv = Conversation::firstOrCreate(
                [
                    'title'     => "قناة مركز: {$center->name}",
                    'type'      => 'center',
                    'center_id' => $center->id,
                    'group_id'  => null,
                ],
                [
                    'created_by' => $creator->id,
                ]
            );

            $userIds = collect();

            // مشرف المركز (إن وجد عمود supervisor_id)
            if (! empty($center->supervisor_id)) {
                $userIds->push($center->supervisor_id);
            }

            // المعلّمون والطلاب من مجموعات هذا المركز
            foreach ($center->groups as $group) {

                // معلّم المجموعة (إن وُجد عمود teacher_id)
                if (! empty($group->teacher_id)) {
                    $userIds->push($group->teacher_id);
                }

                // الطلاب عبر enrollments (group_id -> student_id)
                $studentIds = Enrollment::where('group_id', $group->id)
                    ->pluck('student_id');

                $userIds = $userIds->merge($studentIds);
            }

            // إدراج المشاركين دون تكرار وقيم فارغة
            foreach ($userIds->filter()->unique() as $uid) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $centerConv->id,
                    'user_id'         => $uid,
                ]);
            }
        });

        /**
         * 3) قنوات الحلقات/المجموعات
         *   - معلّم المجموعة (teacher_id إن وُجد)
         *   - الطلاب من جدول enrollments
         */
        Group::all()->each(function (Group $group) use ($creator) {

            $groupConv = Conversation::firstOrCreate(
                [
                    'title'     => "حلقة: {$group->name}",
                    'type'      => 'group',
                    'center_id' => $group->center_id,
                    'group_id'  => $group->id,
                ],
                [
                    'created_by' => $creator->id,
                ]
            );

            // المعلّم
            if (! empty($group->teacher_id)) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $groupConv->id,
                    'user_id'         => $group->teacher_id,
                ]);
            }

            // الطلاب عبر enrollments
            $studentIds = Enrollment::where('group_id', $group->id)
                ->pluck('student_id')
                ->unique();

            foreach ($studentIds as $sid) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $groupConv->id,
                    'user_id'         => $sid,
                ]);
            }
        });

        $this->command->info('تم إنشاء القنوات العامة وقنوات المراكز والمجموعات وإضافة المشاركين بنجاح.');
    }
}
