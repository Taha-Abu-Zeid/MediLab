@extends('layouts.admin-layout')

@section('content')
    <!-- Hero Section -->
    <x-admin.hero />

    <!-- About Section -->
    <x-admin.about />

    <!-- Stats Section -->
    <x-admin.stats :stats="$stats ?? []" />

    <!-- Services Section -->
    <x-admin.services />

    <!-- Appointment Section -->
    <x-admin.appointment :departments="$departments"  />

    <!-- Departments Section -->
    <x-admin.departments />
    <!-- Doctors Section -->
    <x-admin.doctors />
    
    <!-- FAQ Section -->
   <x-faq :faqs="$faqs" />

   <!-- Testimonials Section -->
    <x-admin.testimonials />

   <!-- Gallery Section -->  
    <x-admin.gallery />
    <!-- Gallery Section -->
     <x-admin.contact />        

@endsection
