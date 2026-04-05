@php $icons = ['kofe' => '☕', 'choy' => '🍵', 'moxito' => '🧃', 'boshqa' => '🥤']; @endphp
<div class="dc">
    <div class="dc-img">
        @if($drink->photo)<img src="{{Storage::url($drink->photo)}}" alt="" />
        @else <span>{{$icons[$drink->type] ?? '☕'}}</span> @endif
        <span class="dc-tag">{{ucfirst($drink->type)}}</span>
    </div>
    <div class="dc-body">
        <div class="dc-name">{{$drink->name}}</div>
        @if(!empty($drink->description))
            <div class="dc-desc">{{Str::limit($drink->description, 55)}}</div>
        @endif
        <div class="dc-prices">
            @foreach($drink->sizes as $sz)
                <span class="dc-pill"><strong>{{$sz->label}}</strong> {{number_format($sz->price)}}</span>
            @endforeach
        </div>
    </div>
    <button class="dc-btn" type="button" onclick="openModal({{$drink->id}})">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="9" cy="21" r="1" />
            <circle cx="20" cy="21" r="1" />
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
        </svg>
        Korzinkaga qo'shish
    </button>
</div>