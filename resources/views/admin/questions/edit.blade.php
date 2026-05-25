{{--
    Edit soal — reuse form create.blade.php.
    $question dan $categories sudah di-pass dari QuestionController::edit()
    Form auto detect edit mode via isset($question).
--}}
@include('admin.questions.create')
