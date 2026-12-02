@extends('layouts.app')

@section('title', 'Vendordesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Vendordesk</h1>
        <p>Vendordesk keeps a vendor, what they supply, and the terms in days.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Vendors</a>
        </div>
        <ul><li><strong>Vendor</strong> — stored on each Vendor Manager record.</li><li><strong>Supplies</strong> — stored on each Vendor Manager record.</li><li><strong>Terms days</strong> — stored on each Vendor Manager record.</li><li><strong>Active</strong> — stored on each Vendor Manager record.</li></ul>
    </div>
</section>
@endsection
