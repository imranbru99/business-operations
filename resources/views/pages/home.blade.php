@extends('layouts.app')
@section('title', 'Goldenpoint')
@section('meta_description', 'Goldenpoint keeps Business Operations on one screen so a local business team in Karachi can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Local business</p>
<h1>Business Operations</h1>
<p>Goldenpoint keeps Business Operations on one screen so a local business team in Karachi can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenpoint keeps</h2>
<p class="lede">These six books are the operating record for Business Operations. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Operations</h3><p>Job title, Booked for, Charge, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Operations</h3><p>Account, Phone, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenpoint</h3><p>Reference, Chase on, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Role title, Shift, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Operations</h3><p>Supplier, Item, Supplier SKU, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenpoint</h3><p>Entry, Happened, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-operations.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-operations.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
