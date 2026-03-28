@extends('layout.master')

@section('title', 'Resume Summary')

@section('content')
<script src="https://js.puter.com/v2/"></script>
 <div class="container mt-5">
    <div id="resume-overview">Analyzing your Resume..... </div>
  </div>
  <script src="public/js/script.js"></script>
  <script type="text/javascript">
    const resume = "{{ $resumeFile }}"
    const jobTitle = "{{ $jobTitle }}"
    const description = "{{ $description }}"
    printResume(resume, jobTitle, description)
  </script>
@endsection