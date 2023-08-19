<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Resources\Json\JsonResource;

class MemberCourseResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'=>$this->id,
            'teacher_name'=>teacher_name($this->teacher_id),
            'student_name'=>student_name($this->family_member_id),
            'course_name'=>$this->name_en,
            'class_time'=>$this->name_en,
            'class_duration'=>$this->name_en,
            'class_status'=>$this->name_en,
            // 'image'=>$this->image!=null ? $this->image : 'https://picsum.photos/200/300',
        ];

    }
}
