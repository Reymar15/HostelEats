@extends('layouts.app')

@section('content')
    <section class="profile-card" data-searchable="{{ strtolower(implode(' ', $profile)) }}">
        <span class="profile-avatar">JD</span>
        <div>
            <p class="crumb">Student Profile</p>
            <h2>{{ $profile['name'] }}</h2>
            <p>{{ $profile['email'] }}</p>
        </div>
        <dl>
            <div><dt>Name</dt><dd>{{ $profile['name'] }}</dd></div>
            <div><dt>Email</dt><dd>{{ $profile['email'] }}</dd></div>
            <div><dt>Student ID</dt><dd>{{ $profile['student_id'] }}</dd></div>
            <div><dt>Hostel Block</dt><dd>{{ $profile['hostel_block'] }}</dd></div>
        </dl>
    </section>
@endsection
