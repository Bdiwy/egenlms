<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Resources\Json\JsonResource;

class MemberCourseDetailsResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        // if($this->class_status==)
        return [
            'id'=>$this->id,
            'teacher_name'=>teacher_name($this->teacher_id),
            'student_name'=>student_name($this->student_id),
            'course_name'=>course_name($this->active_course_id),
            'class_date'=>$this->student_date,
            'class_time'=>$this->student_time,
            'type'  =>$this->type,
            'class_duration'=>$this->duration,
            'class_status' => $this->status,
            'zoom_link' => route('student.session.classRoom', [base64_encode($this->id), '1'])
            // 'image'=>$this->image!=null ? $this->image : 'https://picsum.photos/200/300',
        ];

    }
}
