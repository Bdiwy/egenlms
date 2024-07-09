<?php

namespace App\Rules;

use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Contracts\Validation\Rule;

class UserExists implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $existsInUsers = User::where('id', $value)->exists();
        $existsInStudents = Student::where('id', $value)->exists();
        $existsInTeachers = Teacher::where('id', $value)->exists();

        return $existsInUsers || $existsInStudents || $existsInTeachers;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The validation error message.';
    }
}
