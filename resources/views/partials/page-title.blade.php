<!-- start page-title -->
<section class="page-title"@if(!empty($bgImage)) style="background-image: url('{{ $bgImage }}');"@endif>
    <div class="container">
        <div class="row">
            <div class="col col-xs-12">
                <h2>{{ $title ?? 'Page' }}</h2>
                @isset($subtitle)
                    <p>{{ $subtitle }}</p>
                @endisset
            </div>
        </div>
    </div>
</section>
<!-- end page-title -->
