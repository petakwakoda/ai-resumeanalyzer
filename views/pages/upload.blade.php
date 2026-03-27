@extends('layout.master')

@section('title', 'Upload Resume')

@section('content')
<div class="container col-md-6 col-md-offset-3 mt-5">
    <h3>Upload your resume</h3>
    <form method="POST" action="{{ $routes['resume_send'] }}" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="job-title" class="form-label">Job Title</label>
            <input type="text" name="job-title" class="form-control" required>
        </div>
        <div class="mb-3">
        	<label for="description" class="form-label">Job Description</label>
        	<textarea  rows="5" name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label for="resume" class="form-label">Choose PDF or Doc File</label>
            <input type="file" name="resume" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Analyze Resume</button>
    </form>
</div>
@endsection