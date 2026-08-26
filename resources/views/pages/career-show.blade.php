@extends('layouts.app')
@section('title', $career->title)

@section('content')
@include('partials.page-title', ['title' => $career->title, 'subtitle' => $career->location.' · '.$career->type])

<div class="section-padding">
    <div class="container">
        @if(session('success'))
            <div class="alert" style="background:#e6f7ee;color:#1e7e51;padding:14px 18px;border-radius:8px;margin-bottom:24px">{{ session('success') }}</div>
        @endif
        <div class="row">
            <div class="col col-lg-7 col-12">
                <h3>About the Role</h3>
                <div>{!! $career->description !!}</div>
                <h3 style="margin-top:24px">Requirements</h3>
                <div>{!! $career->requirements !!}</div>
            </div>
            <div class="col col-lg-5 col-12">
                <div style="border:1px solid #eee;border-radius:8px;padding:26px">
                    <h3>Apply Now</h3>
                    @if($errors->any())
                        <div style="background:#fdecea;color:#b71c1c;padding:10px;border-radius:6px;margin-bottom:14px">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('careers.apply', $career->slug) }}" enctype="multipart/form-data">
                        @csrf
                        <div style="margin-bottom:14px"><input type="text" name="name" value="{{ old('name') }}" placeholder="Full Name *" required style="width:100%;padding:11px;border:1px solid #ddd;border-radius:6px"></div>
                        <div style="margin-bottom:14px"><input type="email" name="email" value="{{ old('email') }}" placeholder="Email *" required style="width:100%;padding:11px;border:1px solid #ddd;border-radius:6px"></div>
                        <div style="margin-bottom:14px"><input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone" style="width:100%;padding:11px;border:1px solid #ddd;border-radius:6px"></div>
                        <div style="margin-bottom:14px"><textarea name="cover_letter" placeholder="Cover letter" style="width:100%;padding:11px;border:1px solid #ddd;border-radius:6px;min-height:100px">{{ old('cover_letter') }}</textarea></div>
                        <div style="margin-bottom:14px"><label style="font-size:13px;color:#777">Resume (PDF/DOC)</label><input type="file" name="resume" accept=".pdf,.doc,.docx" style="width:100%"></div>
                        <button type="submit" class="theme-btn">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
