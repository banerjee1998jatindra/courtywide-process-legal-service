@extends('commons.auth-server')
@section('title')
Server Registration Form
@endsection
@section('content')
    <section id="registration" class="my-4 text-center">
        <img class="tp_logo" src="{{ url('/images/countrywideprocess_logo.png') }}" alt="Top Logo">
        <iframe
            src="https://api.leadconnectorhq.com/widget/form/mrkpBZFoB0HuchbNVjAB"
            style="width:100%;height:100%;border:none;border-radius:0px"
            id="inline-mrkpBZFoB0HuchbNVjAB"
            data-layout="{'id':'INLINE'}"
            data-trigger-type="alwaysShow"
            data-trigger-value=""
            data-activation-type="alwaysActivated"
            data-activation-value=""
            data-deactivation-type="neverDeactivate"
            data-deactivation-value=""
            data-form-name="Registration form"
            data-height="3017"
            data-layout-iframe-id="inline-mrkpBZFoB0HuchbNVjAB"
            data-form-id="mrkpBZFoB0HuchbNVjAB"
            title="Registration form"
        >
        </iframe>
    </section>

    <footer>
        <nav class="navbar bg-body-tertiary">
  <div class="container-fluid justify-content-center">
    <span class="navbar-text">
      © {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
    </span>
  </div>
</nav>
    </footer>
@endsection

@section('script')
<script src="https://link.msgsndr.com/js/form_embed.js"></script>

@endsection
