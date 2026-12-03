@extends('layouts.app')
@section('title', 'Business Operations')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Goldenpoint keeps Business Operations on one screen so a local business team in Karachi can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Operations</h3><p>Job title, Booked for, Charge, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Operations</h3><p>Account, Phone, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenpoint</h3><p>Reference, Chase on, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Role title, Shift, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Operations</h3><p>Supplier, Item, Supplier SKU, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenpoint</h3><p>Entry, Happened, Owner, Location</p></div></a></div>
</div></section>
@endsection
