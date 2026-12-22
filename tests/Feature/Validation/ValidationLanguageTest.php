<?php

namespace Tests\Feature\Validation;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_validation_messages_are_clear_vietnamese(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => '',
            'email' => 'email-khong-hop-le',
            'phone' => '123',
            'password' => 'abc',
            'password_confirmation' => 'khong-khop',
        ]);

        $response->assertInvalid(['name', 'email', 'phone', 'password']);
        $errors = session('errors');

        $this->assertSame('Vui lòng nhập họ và tên.', $errors->first('name'));
        $this->assertStringContainsString('định dạng', mb_strtolower($errors->first('email')));
        $this->assertStringContainsString('số điện thoại', mb_strtolower($errors->first('phone')));
        $this->assertStringContainsString('xác nhận mật khẩu', mb_strtolower($errors->first('password')));
    }

    public function test_inline_error_is_bound_to_its_field_for_deduplication(): void
    {
        $this->blade(
            '<x-input-error field="phone_number" :messages="$messages" />',
            ['messages' => ['Vui lòng nhập số thuê bao.']],
        )
            ->assertSee('data-field-error', false)
            ->assertSee('data-error-field="phone_number"', false)
            ->assertSeeText('Vui lòng nhập số thuê bao.');
    }
}
