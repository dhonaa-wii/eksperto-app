@extends('jobseeker.layout')

@section('title', request()->routeIs('employer.dashboard') ? 'Employer Dashboard' : 'Job Seeker Dashboard')
