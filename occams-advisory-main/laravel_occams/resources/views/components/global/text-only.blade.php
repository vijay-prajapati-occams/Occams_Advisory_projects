@props([
    'title' => '',
    'subTitle' => '',
    'descriptions' => [],
    'titleFont' => '',
    'subtitleFont' => '',
    'descFont' => '',
])




<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div>
                <h1 class="{{ $titleFont }}">{{ $title }}</h1>
                <h2 class="{{ $subtitleFont }}">{{ $subTitle }}</h2>
                @foreach ($descriptions as $description)
                    <p class="{{ $descFont }}">{{ $description }}</p>
                @endforeach
            </div>
        </div>
    </div>
</div>
