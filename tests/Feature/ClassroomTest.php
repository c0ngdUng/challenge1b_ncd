<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Challenge;
use App\Models\Message;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClassroomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('private');
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $name = 'student1'): User
    {
        return User::where('username', $name)->firstOrFail();
    }

    private function document(string $name = 'lesson.txt', string $text = 'Classroom sample document.'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $text);
    }

    private function assignment(): Assignment
    {
        $this->actingAs($this->user('teacher1'))->post('/assignments', ['title' => 'Bài tập thử nghiệm', 'file' => $this->document()])->assertSessionHasNoErrors();

        return Assignment::latest('id')->firstOrFail();
    }

    private function challenge(): Challenge
    {
        $this->actingAs($this->user('teacher1'))->post('/challenges', ['title' => 'Câu đố thử nghiệm', 'hint' => 'Gợi ý thử nghiệm', 'file' => $this->document('Dong Song.txt', "Văn bản thử nghiệm\nDòng thứ hai.")])->assertSessionHasNoErrors();

        return Challenge::latest('id')->firstOrFail();
    }

    public function test_guests_must_sign_in(): void
    {
        foreach (['/dashboard', '/users', '/profile', '/assignments', '/challenges'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->get('/login')->assertOk()->assertSee('Đăng nhập lớp học');
    }

    public function test_all_four_required_accounts_can_sign_in_and_sign_out(): void
    {
        foreach (['teacher1', 'teacher2', 'student1', 'student2'] as $username) {
            $this->post('/login', ['username' => $username, 'password' => '123456a@A'])->assertRedirect('/dashboard');
            $this->assertAuthenticatedAs($this->user($username));
            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_bad_credentials_are_rejected_without_disclosing_password(): void
    {
        $this->post('/login', ['username' => 'student1', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertArrayNotHasKey('password', session()->getOldInput());
    }

    public function test_seeder_never_resets_a_modified_account(): void
    {
        $u = $this->user();
        $u->update(['email' => 'changed@example.com', 'password' => 'Other123!']);
        $this->seed();
        $this->assertSame('changed@example.com', $u->fresh()->email);
        $this->assertTrue(Hash::check('Other123!', $u->fresh()->password));
        $this->assertSame(4, User::count());
    }

    public function test_teacher_can_create_update_and_delete_a_student(): void
    {
        $this->actingAs($this->user('teacher1'));
        $this->get('/students/create')->assertOk();
        $data = ['username' => 'newstudent', 'name' => 'Sinh viên mới', 'email' => 'new@example.com', 'phone' => '0903334444', 'password' => '123456a@A', 'password_confirmation' => '123456a@A'];
        $this->post('/students', $data)->assertSessionHasNoErrors();
        $student = $this->user('newstudent');
        $this->assertTrue(Hash::check('123456a@A', $student->password));
        $this->assertSame('student', $student->role);
        $this->get('/students/'.$student->id.'/edit')->assertOk();
        $data['name'] = 'Tên đã chỉnh sửa';
        $data['password'] = null;
        $data['password_confirmation'] = null;
        $this->put('/students/'.$student->id, $data)->assertSessionHasNoErrors();
        $this->assertSame('Tên đã chỉnh sửa', $student->fresh()->name);
        $this->assertTrue(Hash::check('123456a@A', $student->fresh()->password));
        $this->delete('/students/'.$student->id)->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    public function test_student_management_rejects_duplicate_accounts_and_role_changes(): void
    {
        $this->actingAs($this->user('teacher1'))->post('/students', ['username' => 'student1', 'name' => 'Demo', 'email' => 'student1@classroom.example', 'phone' => '0903334444', 'password' => '123456a@A', 'password_confirmation' => '123456a@A', 'role' => 'teacher'])->assertSessionHasErrors(['username', 'email', 'role']);
        $this->assertSame(2, User::where('role', 'teacher')->count());
    }

    public function test_student_cannot_use_teacher_routes(): void
    {
        $assignment = $this->assignment();
        $challenge = $this->challenge();
        $this->actingAs($this->user());
        $this->get('/students/create')->assertForbidden();
        $this->post('/students', [])->assertForbidden();
        $this->put('/students/'.$this->user('student2')->id, [])->assertForbidden();
        $this->delete('/students/'.$this->user('student2')->id)->assertForbidden();
        $this->post('/assignments', [])->assertForbidden();
        $this->delete('/assignments/'.$assignment->id)->assertForbidden();
        $this->post('/challenges', [])->assertForbidden();
        $this->delete('/challenges/'.$challenge->id)->assertForbidden();
    }

    public function test_teacher_records_cannot_be_edited_or_deleted_through_student_routes(): void
    {
        $teacher = $this->user('teacher2');
        $this->actingAs($this->user('teacher1'));
        $this->get('/students/'.$teacher->id.'/edit')->assertNotFound();
        $this->delete('/students/'.$teacher->id)->assertNotFound();
        $this->assertDatabaseHas('users', ['id' => $teacher->id, 'role' => 'teacher']);
    }

    public function test_student_can_update_contact_information_and_password(): void
    {
        $student = $this->user();
        $this->actingAs($student)->patch('/profile', ['email' => 'changed@example.com', 'phone' => '0901231234', 'current_password' => '123456a@A', 'password' => 'New12345!', 'password_confirmation' => 'New12345!'])->assertSessionHasNoErrors();
        $student->refresh();
        $this->assertSame('changed@example.com', $student->email);
        $this->assertSame('student1', $student->username);
        $this->assertTrue(Hash::check('New12345!', $student->password));
    }

    public function test_student_cannot_change_username_full_name_or_role(): void
    {
        $u = $this->user();
        $this->actingAs($u)->patch('/profile', ['email' => $u->email, 'phone' => $u->phone, 'username' => 'changed', 'name' => 'Changed', 'role' => 'teacher'])->assertSessionHasErrors(['username', 'name', 'role']);
        $this->assertSame('student1', $u->fresh()->username);
        $this->assertSame('student', $u->fresh()->role);
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $u = $this->user();
        $this->actingAs($u)->patch('/profile', ['email' => $u->email, 'phone' => $u->phone, 'current_password' => 'Wrong123!', 'password' => 'New12345!', 'password_confirmation' => 'New12345!'])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('123456a@A', $u->fresh()->password));
    }

    public function test_any_logged_in_user_can_view_directory_and_other_profiles(): void
    {
        foreach (['teacher1', 'student1'] as $name) {
            $this->actingAs($this->user($name))->get('/users')->assertOk()->assertSee('Thành viên lớp học')->assertSee('teacher2');
            $this->get('/users/'.$this->user('student2')->id)->assertOk()->assertSee('Bảng lời nhắn')->assertDontSee('123456a@A');
        }
    }

    public function test_messages_can_be_sent_edited_and_deleted_by_sender(): void
    {
        $recipient = $this->user('teacher1');
        $this->actingAs($this->user())->post('/users/'.$recipient->id.'/messages', ['body' => 'Lời nhắn ban đầu'])->assertRedirect('/users/'.$recipient->id);
        $m = Message::firstOrFail();
        $this->patch('/messages/'.$m->id, ['body' => 'Lời nhắn đã sửa'])->assertSessionHasNoErrors();
        $this->assertSame('Lời nhắn đã sửa', $m->fresh()->body);
        $this->delete('/messages/'.$m->id)->assertRedirect('/users/'.$recipient->id);
        $this->assertDatabaseMissing('messages', ['id' => $m->id]);
    }

    public function test_other_users_including_teacher_cannot_modify_someone_elses_message(): void
    {
        $m = Message::create(['sender_id' => $this->user()->id, 'recipient_id' => $this->user('teacher1')->id, 'body' => '<b>Xin chào</b>']);
        foreach (['student2', 'teacher1'] as $name) {
            $this->actingAs($this->user($name))->patch('/messages/'.$m->id, ['body' => 'Changed'])->assertForbidden();
            $this->delete('/messages/'.$m->id)->assertForbidden();
        }
        $this->get('/users/'.$m->recipient_id)->assertSee('&lt;b&gt;Xin chào&lt;/b&gt;', false)->assertDontSee('<b>Xin chào</b>', false);
    }

    public function test_messages_validate_empty_and_excessively_long_content(): void
    {
        $this->actingAs($this->user())->post('/users/'.$this->user('teacher1')->id.'/messages', ['body' => ' '])->assertSessionHasErrors('body');
        $this->post('/users/'.$this->user('teacher1')->id.'/messages', ['body' => str_repeat('a', 2001)])->assertSessionHasErrors('body');
        $this->assertSame(0, Message::count());
    }

    public function test_teacher_uploads_assignment_and_both_roles_can_download_it(): void
    {
        $a = $this->assignment();
        foreach (['teacher2', 'student1', 'student2'] as $name) {
            $this->actingAs($this->user($name))->get('/assignments')->assertOk()->assertSee($a->title);
            $this->get('/assignments/'.$a->id)->assertOk();
            $this->get('/assignments/'.$a->id.'/download')->assertOk()->assertDownload('lesson.txt');
        }
        Storage::disk('private')->assertExists($a->file_path);
    }

    public function test_student_can_submit_and_replace_their_own_work_only(): void
    {
        $a = $this->assignment();
        $this->actingAs($this->user())->post('/assignments/'.$a->id.'/submissions', ['file' => $this->document('work.txt', 'First work')])->assertSessionHasNoErrors();
        $s = Submission::firstOrFail();
        $old = $s->file_path;
        $this->post('/assignments/'.$a->id.'/submissions', ['file' => $this->document('new.txt', 'New work'), 'student_id' => $this->user('student2')->id])->assertSessionHasNoErrors();
        $this->assertSame(1, Submission::count());
        $this->assertSame($this->user()->id, $s->fresh()->student_id);
        Storage::disk('private')->assertMissing($old);
        Storage::disk('private')->assertExists($s->fresh()->file_path);
    }

    public function test_only_teachers_can_list_and_download_submissions(): void
    {
        $a = $this->assignment();
        $this->actingAs($this->user())->post('/assignments/'.$a->id.'/submissions', ['file' => $this->document('private-work.txt')])->assertSessionHasNoErrors();
        $s = Submission::firstOrFail();
        foreach (['student1', 'student2'] as $name) {
            $this->actingAs($this->user($name))->get('/assignments/'.$a->id.'/submissions/list')->assertForbidden();
            $this->get('/submissions/'.$s->id.'/download')->assertForbidden();
        }
        foreach (['teacher1', 'teacher2'] as $name) {
            $this->actingAs($this->user($name))->get('/assignments/'.$a->id.'/submissions/list')->assertOk()->assertSee('private-work.txt');
            $this->get('/submissions/'.$s->id.'/download')->assertOk()->assertDownload('private-work.txt');
            $this->post('/assignments/'.$a->id.'/submissions', ['file' => $this->document()])->assertForbidden();
        }
    }

    public function test_upload_rejects_mismatched_types_and_oversized_files(): void
    {
        $this->actingAs($this->user('teacher1'))->post('/assignments', ['title' => 'Test', 'file' => $this->document('invalid.pdf', 'This is plain text, not a PDF.')])->assertSessionHasErrors('file');
        $this->post('/assignments', ['title' => 'Test', 'file' => UploadedFile::fake()->create('huge.txt', 10241, 'text/plain')])->assertSessionHasErrors('file');
        $this->assertSame(0, Assignment::count());
    }

    public function test_challenge_keeps_original_filename_only_on_private_disk(): void
    {
        $c = $this->challenge();
        $row = $c->getAttributes();
        $this->assertSame(['id', 'title', 'hint', 'directory', 'created_by', 'created_at', 'updated_at'], array_keys($row));
        $this->assertStringNotContainsString('Dong Song', json_encode($row));
        Storage::disk('private')->assertExists('challenges/'.$c->directory.'/Dong Song.txt');
        $this->actingAs($this->user())->get('/challenges/'.$c->id)->assertOk()->assertDontSee('Dong Song')->assertDontSee('Văn bản thử nghiệm');
    }

    public function test_challenge_returns_content_only_for_correct_answer_and_never_flashes_answer(): void
    {
        $c = $this->challenge();
        $this->actingAs($this->user())->post('/challenges/'.$c->id.'/solve', ['answer' => 'incorrect'])->assertStatus(422)->assertSee('Đáp án chưa đúng')->assertDontSee('Văn bản thử nghiệm');
        $this->assertArrayNotHasKey('answer', session()->getOldInput());
        $this->post('/challenges/'.$c->id.'/solve', ['answer' => 'DONG SONG.TXT'])->assertOk()->assertSee('Văn bản thử nghiệm')->assertSee('Dòng thứ hai.');
        $this->post('/challenges/'.$c->id.'/solve', ['answer' => 'dong song'])->assertOk()->assertSee('Chính xác!');
        $this->post('/challenges/'.$c->id.'/solve', ['answer' => str_repeat('x', 256)])->assertSessionHasErrors('answer');
        $this->assertArrayNotHasKey('answer', session()->getOldInput());
    }

    public function test_challenge_rejects_invalid_filename_and_non_utf8(): void
    {
        $this->actingAs($this->user('teacher1'));
        foreach (['co  hai.txt', 'tên có dấu.txt', 'bad_name.txt', 'bad.php', ' leading.txt'] as $name) {
            $this->post('/challenges', ['title' => 'Test', 'hint' => 'Hint', 'file' => $this->document($name)])->assertSessionHasErrors('file');
        }
        $this->post('/challenges', ['title' => 'Test', 'hint' => 'Hint', 'file' => $this->document('Valid Name.txt', "\xFF\xFE\x00")])->assertSessionHasErrors('file');
        $this->assertSame(0, Challenge::count());
    }

    public function test_deleting_assignment_and_challenge_cleans_files(): void
    {
        $a = $this->assignment();
        $c = $this->challenge();
        $this->actingAs($this->user())->post('/assignments/'.$a->id.'/submissions', ['file' => $this->document('work.txt')]);
        $s = Submission::firstOrFail();
        $this->actingAs($this->user('teacher2'))->delete('/assignments/'.$a->id)->assertRedirect('/assignments');
        Storage::disk('private')->assertMissing($a->file_path);
        Storage::disk('private')->assertMissing($s->file_path);
        $this->assertSame(0, Submission::count());
        $this->delete('/challenges/'.$c->id)->assertRedirect('/challenges');
        Storage::disk('private')->assertMissing('challenges/'.$c->directory.'/Dong Song.txt');
    }

    public function test_deleting_student_cleans_their_submissions_and_messages(): void
    {
        $a = $this->assignment();
        $u = $this->user();
        $this->actingAs($u)->post('/assignments/'.$a->id.'/submissions', ['file' => $this->document('work.txt')]);
        $s = Submission::firstOrFail();
        $this->post('/users/'.$this->user('teacher1')->id.'/messages', ['body' => 'Hello']);
        $this->actingAs($this->user('teacher1'))->delete('/students/'.$u->id)->assertRedirect('/users');
        $this->assertSame(0, Submission::count());
        $this->assertSame(0, Message::count());
        Storage::disk('private')->assertMissing($s->file_path);
        Storage::disk('private')->assertExists($a->file_path);
    }

    public function test_html_has_security_headers_and_profile_and_challenge_views_render(): void
    {
        $c = $this->challenge();
        $this->actingAs($this->user())->get('/dashboard')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'DENY');
        $this->get('/profile')->assertOk()->assertSee('Hồ sơ cá nhân');
        $this->get('/challenges')->assertOk()->assertSee($c->title);
        $this->get('/users?q=student1')->assertOk()->assertSee('student1');
        $this->get('/users?role=teacher')->assertOk()->assertSee('teacher1')->assertDontSee('@student1');
    }

    public function test_missing_files_return_404_instead_of_leaking_server_details(): void
    {
        $a = $this->assignment();
        Storage::disk('private')->delete($a->file_path);
        $this->actingAs($this->user())->get('/assignments/'.$a->id.'/download')->assertNotFound();
        $this->get('/challenges/999999')->assertNotFound();
    }
}
