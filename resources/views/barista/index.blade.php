@extends('barista.app')

@section('styles')
    <style>
        :root {
            --cdk: #2a1a10;
            --cmid: #8B5E3C;
            --cwarm: #c07850;
            --cream: #fdf6ee;
            --cream2: #f5ece0;
            --border: #ede0d4;
            --muted: #9a7f6a;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* LAYOUT */
        .bl-wrap {
            display: flex;
            height: calc(100vh - 56px);
            overflow: hidden;
        }

        /* LEFT */
        .bl-menu {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: var(--cream2);
        }

        .bl-tabs {
            display: flex;
            gap: 8px;
            padding: 14px 16px 10px;
            overflow-x: auto;
            flex-shrink: 0;
            scrollbar-width: none;
        }

        .bl-tabs::-webkit-scrollbar {
            display: none;
        }

        .bl-tab {
            flex-shrink: 0;
            padding: 7px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: 1.5px solid var(--border);
            background: white;
            color: var(--muted);
            transition: all .18s;
        }

        .bl-tab.on {
            background: var(--cdk);
            color: white;
            border-color: var(--cdk);
        }

        .bl-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 0 16px 20px;
        }

        .bl-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .bl-scroll::-webkit-scrollbar-thumb {
            background: #ddd0c4;
            border-radius: 4px;
        }

        .bl-sec {
            display: none;
        }

        .bl-sec.on {
            display: block;
        }

        .bl-sec-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin: 18px 0 10px;
        }

        /* DRINK CARD */
        .dg {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(155px, 1fr));
            gap: 12px;
        }

        .dc {
            background: white;
            border-radius: 16px;
            border: 1.5px solid var(--border);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform .18s, box-shadow .18s;
        }

        .dc:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(111, 61, 42, .13);
        }

        .dc-img {
            height: 96px;
            background: linear-gradient(135deg, #f0e2d0, #dbb896);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            overflow: hidden;
            position: relative;
            flex-shrink: 0;
        }

        .dc-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dc-tag {
            position: absolute;
            top: 7px;
            left: 7px;
            background: rgba(20, 12, 8, .55);
            backdrop-filter: blur(4px);
            color: white;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 20px;
        }

        .dc-body {
            padding: 9px 11px 6px;
            flex: 1;
        }

        .dc-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--cdk);
            line-height: 1.2;
        }

        .dc-desc {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
            line-height: 1.35;
        }

        .dc-prices {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
            margin-top: 6px;
        }

        .dc-pill {
            background: rgba(192, 120, 80, .1);
            border: 1px solid rgba(192, 120, 80, .22);
            border-radius: 7px;
            padding: 2px 7px;
            font-size: 10px;
            font-weight: 600;
            color: var(--cmid);
        }

        .dc-btn {
            margin: 6px 10px 10px;
            padding: 9px;
            background: linear-gradient(135deg, #a0704a, #c07850);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: opacity .15s;
        }

        .dc-btn:hover {
            opacity: .88;
        }

        /* PRODUCT CARD — xuddi drink card */
        .dg .pc {
            background: white;
            border-radius: 16px;
            border: 1.5px solid var(--border);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform .18s, box-shadow .18s;
        }

        .dg .pc:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(111, 61, 42, .13);
        }

        .pc-img {
            height: 96px;
            background: linear-gradient(135deg, #f0e2d0, #dbb896);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .pc-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .pc-body {
            padding: 9px 11px 6px;
            flex: 1;
        }

        .pc-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--cdk);
        }

        .pc-stock {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .pc-price {
            font-size: 13px;
            font-weight: 700;
            color: var(--cwarm);
            margin-top: 5px;
        }

        .pc-btn {
            margin: 6px 10px 10px;
            padding: 9px;
            background: linear-gradient(135deg, #a0704a, #c07850);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: opacity .15s;
        }

        .pc-btn:hover {
            opacity: .88;
        }

        /* CART */
        .bl-cart {
            width: 320px;
            flex-shrink: 0;
            background: white;
            border-left: 1.5px solid var(--border);
            display: flex;
            flex-direction: column;
        }

        .ch {
            padding: 15px 16px 12px;
            border-bottom: 1px solid #f2e8df;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .ch-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ch-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--cdk);
        }

        .ch-badge {
            background: var(--cwarm);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            min-width: 22px;
            text-align: center;
        }

        .ch-clear {
            font-size: 12px;
            color: #e74c3c;
            cursor: pointer;
            background: none;
            border: none;
            font-family: inherit;
        }

        .cb {
            flex: 1;
            overflow-y: auto;
            padding: 10px 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cb::-webkit-scrollbar {
            width: 3px;
        }

        .cb::-webkit-scrollbar-thumb {
            background: #ddd0c4;
        }

        .cempty {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            gap: 8px;
            text-align: center;
            padding: 20px;
        }

        .cempty-ico {
            font-size: 40px;
        }

        .cempty-t {
            font-size: 14px;
            font-weight: 600;
        }

        .cempty-s {
            font-size: 12px;
        }

        /* CART ITEM */
        .ci {
            background: var(--cream);
            border-radius: 12px;
            padding: 10px 12px;
        }

        .ci-top {
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .ci-name {
            flex: 1;
            font-size: 13px;
            font-weight: 600;
            color: var(--cdk);
            line-height: 1.3;
        }

        .ci-size {
            display: inline-block;
            font-size: 10px;
            background: rgba(192, 120, 80, .15);
            color: var(--cwarm);
            padding: 1px 6px;
            border-radius: 6px;
            font-weight: 700;
            margin-left: 3px;
            vertical-align: middle;
        }

        .ci-rm {
            background: none;
            border: none;
            color: #ccc;
            cursor: pointer;
            font-size: 20px;
            line-height: 1;
            flex-shrink: 0;
            padding: 0;
            transition: color .15s;
        }

        .ci-rm:hover {
            color: #e74c3c;
        }

        .ci-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 7px;
        }

        .ci-count {
            font-size: 12px;
            color: var(--muted);
            background: white;
            padding: 3px 10px;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .ci-price {
            font-size: 13px;
            font-weight: 700;
            color: var(--cwarm);
        }

        .ci-qty {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .ci-qbtn {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            border: 1.5px solid var(--border);
            background: white;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cmid);
            transition: all .15s;
            line-height: 1;
        }

        .ci-qbtn:hover {
            background: var(--cwarm);
            color: white;
            border-color: var(--cwarm);
        }

        .ci-qnum {
            font-size: 14px;
            font-weight: 700;
            color: var(--cdk);
            min-width: 18px;
            text-align: center;
        }

        .ci-adds {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 7px;
        }

        .ci-add {
            font-size: 11px;
            background: #eaf3fb;
            color: #2980b9;
            padding: 2px 7px 2px 9px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .ci-add-rm {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #e74c3c;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            flex-shrink: 0;
        }

        .ci-add-rm:hover {
            background: #c0392b;
        }

        .cdivider {
            height: 1px;
            background: #f2e8df;
            margin: 4px 0;
        }

        .ctotal {
            display: flex;
            justify-content: space-between;align-items:center;padding:4px 2px;}
    .ctotal-lbl{font-size:13px;color:var(--muted);}
    .ctotal-val{font-family:'Playfair Display',serif;font-size:20px;color:var(--cdk);}

    /* CART FOOTER */
    .cf{padding:12px 14px;border-top:1px solid #f2e8df;flex-shrink:0;}
    .cpay{display:flex;gap:8px;margin-bottom:10px;}
    .cpay-btn{flex:1;padding:9px;border-radius:10px;border:1.5px solid var(--border);background:white;font-family:inherit;font-size:13px;font-weight:500;cursor:pointer;color:var(--muted);transition:all .18s;}
    .cpay-btn.on{background:var(--cdk);color:white;border-color:var(--cdk);}
    .cord-btn{width:100%;padding:13px;background:linear-gradient(135deg,#a0704a,#c07850);color:white;border:none;border-radius:12px;font-family:'Playfair Display',serif;font-size:17px;cursor:pointer;transition:opacity .2s;}
    .cord-btn:hover{opacity:.9;}
    .cord-btn:disabled{opacity:.35;cursor:not-allowed;}

    /* MODAL */
    .mo{display:none;position:fixed;inset:0;background:rgba(26,15,10,.65);backdrop-filter:blur(6px);z-index:400;align-items:flex-end;justify-content:center;}
    .mo.on{display:flex;}
    .mo-box{background:white;width:100%;max-width:460px;border-radius:22px 22px 0 0;max-height:90vh;overflow-y:auto;animation:suUp .28s cubic-bezier(.34,1.56,.64,1);}
    @keyframes suUp{from{transform:translateY(60px);opacity:0;}to{transform:translateY(0);opacity:1;}}
    .mo-hero{height:140px;background:linear-gradient(135deg,#f0e2d0,#dbb896);display:flex;align-items:center;justify-content:center;font-size:56px;border-radius:22px 22px 0 0;overflow:hidden;position:relative;flex-shrink:0;}
    .mo-hero img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;}
    .mo-hero-grad{position:absolute;inset:0;background:linear-gradient(to top,rgba(26,15,10,.6) 0%,transparent 55%);}
    .mo-hero-txt{position:absolute;bottom:12px;left:18px;right:18px;z-index:2;}
    .mo-hero-name{font-family:'Playfair Display',serif;font-size:20px;color:white;}
    .mo-hero-desc{font-size:12px;color:rgba(255,255,255,.7);margin-top:2px;}
    .mo-body{padding:18px 18px 0;}
    .mo-stitle{font-size:10px;font-weight:700;letter-spacing:1.8px;text-transform:uppercase;color:var(--muted);margin-bottom:10px;}

    /* Sizes */
    .mo-sizes{display:flex;gap:9px;margin-bottom:18px;}
    .mo-sz{flex:1;border:2px solid var(--border);border-radius:13px;padding:11px 6px;text-align:center;cursor:pointer;transition:all .18s;background:var(--cream);position:relative;}
    .mo-sz:hover{border-color:var(--cwarm);}
    .mo-sz.on{border-color:var(--cwarm);background:rgba(192,120,80,.1);}
    .mo-sz-chk{position:absolute;top:6px;right:6px;width:16px;height:16px;border-radius:50%;background:var(--cwarm);color:white;font-size:9px;display:none;align-items:center;justify-content:center;font-weight:700;}
    .mo-sz.on .mo-sz-chk{display:flex;}
    .mo-sz-lbl{font-size:20px;font-weight:800;color:var(--cdk);}
    .mo-sz-ml{font-size:11px;color:var(--muted);margin-top:1px;}
    .mo-sz-price{font-size:12px;font-weight:700;color:var(--cwarm);margin-top:4px;}

    /* Qty */
    .mo-qty{display:flex;align-items:center;gap:12px;margin-bottom:18px;}
    .mo-qty-lbl{font-size:13px;color:var(--muted);flex:1;}
    .mo-qbtn{width:34px;height:34px;border-radius:10px;border:1.5px solid var(--border);background:white;font-size:20px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--cmid);transition:all .15s;}
    .mo-qbtn:hover{background:var(--cwarm);color:white;border-color:var(--cwarm);}
    .mo-qnum{font-size:20px;font-weight:800;color:var(--cdk);min-width:28px;text-align:center;}

    /* Additions */
    .mo-adds{display:flex;flex-direction:column;gap:7px;margin-bottom:18px;}
    .mo-add{display:flex;align-items:center;gap:11px;padding:11px 13px;border:1.5px solid var(--border);border-radius:11px;cursor:pointer;transition:all .15s;}
    .mo-add:hover{border-color:var(--cwarm);}
    .mo-add.on{border-color:var(--cwarm);background:rgba(192,120,80,.07);}
    .mo-add-chk{width:20px;height:20px;border-radius:6px;border:2px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;transition:all .15s;color:white;}
    .mo-add.on .mo-add-chk{background:var(--cwarm);border-color:var(--cwarm);}
    .mo-add-ico{font-size:18px;flex-shrink:0;}
    .mo-add-name{font-size:14px;font-weight:500;color:var(--cdk);flex:1;}
    .mo-add-price{font-size:13px;color:var(--cwarm);font-weight:600;white-space:nowrap;}

    .mo-foot{display:flex;gap:9px;padding:14px 18px;border-top:1px solid #f2e8df;position:sticky;bottom:0;background:white;}
    .mo-cancel{padding:12px 16px;background:var(--cream2);border:1px solid var(--border);border-radius:11px;font-family:inherit;font-size:14px;cursor:pointer;color:var(--muted);}
    .mo-confirm{flex:1;padding:12px;background:linear-gradient(135deg,#a0704a,#c07850);color:white;border:none;border-radius:11px;font-family:inherit;font-size:15px;font-weight:600;cursor:pointer;transition:opacity .15s;}
    .mo-confirm:hover{opacity:.88;}
    .mo-confirm:disabled{opacity:.35;cursor:not-allowed;}
    </style>
@endsection

@section('content')
    <div class="bl-wrap">

        {{-- CHAP: MENU --}}
        <div class="bl-menu">
            <div class="bl-tabs">
                <div class="bl-tab on" onclick="switchSec('all',this)">✨ Barchasi</div>
                @foreach($categories as $cat)
                    <div class="bl-tab" onclick="switchSec('cat{{$cat->id}}',this)">{{$cat->name}}</div>
                @endforeach
                @if($products->count())
                    <div class="bl-tab" onclick="switchSec('prods',this)">📦 Mahsulotlar</div>
                @endif
            </div>

            <div class="bl-scroll">

                {{-- ALL --}}
                <div class="bl-sec on" id="sec-all">
                    @foreach($categories as $cat)
                        @php $cd = $drinks->get($cat->id, collect()); @endphp
                        @if($cd->count())
                            <div class="bl-sec-title">{{$cat->name}}</div>
                            <div class="dg">
                                @foreach($cd as $drink)
                                    @include('barista._card', compact('drink'))
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                    @php $nd = $drinks->get(null, collect()); @endphp
                    @if($nd->count())
                        <div class="bl-sec-title">Boshqa</div>
                        <div class="dg">
                            @foreach($nd as $drink)
                                @include('barista._card', compact('drink'))
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- BY CATEGORY --}}
                @foreach($categories as $cat)
                    <div class="bl-sec" id="sec-cat{{$cat->id}}">
                        <div class="bl-sec-title">{{$cat->name}}</div>
                        <div class="dg">
                            @foreach($drinks->get($cat->id, collect()) as $drink)
                                @include('barista._card', compact('drink'))
                            @endforeach
                        </div>
                    </div>
                @endforeach

                {{-- PRODUCTS --}}
                @if($products->count())
                    <div class="bl-sec" id="sec-prods">
                        <div class="bl-sec-title">Mahsulotlar</div>
                        <div class="dg">
                            @foreach($products as $p)
                                <div class="dc pc">
                                    <div class="pc-img">
                                        @if($p->photo)<img src="{{Storage::url($p->photo)}}" alt=""/>
                                        @else 📦 @endif
                                    </div>
                                    <div class="dc-body">
                                        <div class="dc-name">{{$p->name}}</div>
                                        <div class="dc-desc">Zaxira: {{$p->count ?? '—'}} dona</div>
                                        <div class="dc-prices">
                                            <span class="dc-pill">{{number_format($p->price ?? $p->sell_price ?? 0)}} so'm</span>
                                        </div>
                                    </div>
                                    <button class="dc-btn" type="button"
                                        onclick="openProdModal({{$p->id}},'{{addslashes($p->name)}}',{{$p->price ?? $p->sell_price ?? 0}},{{$p->count ?? 0}})">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                        Korzinkaga qo'shish
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- O'NG: KORZINKA --}}
        <div class="bl-cart">
            <div class="ch">
                <div class="ch-left">
                    <span class="ch-title">Korzinka</span>
                    <span class="ch-badge" id="cBadge">0</span>
                </div>
                <button class="ch-clear" onclick="clearCart()">Tozalash</button>
            </div>

            <div class="cb" id="cBody">
                <div class="cempty" id="cEmpty">
                    <div class="cempty-ico">☕</div>
                    <div class="cempty-t">Korzinka bo'sh</div>
                    <div class="cempty-s">Ichimlik yoki mahsulot tanlang</div>
                </div>
            </div>

            <div class="cf">
                <div class="cpay">
                    <button class="cpay-btn on" id="btnCash" onclick="setPay('cash')">💵 Naqd</button>
                    <button class="cpay-btn" id="btnCard" onclick="setPay('card')">💳 Karta</button>
                </div>
                <form id="oForm" action="{{route('barista.store')}}" method="POST">
                    @csrf
                    <input type="hidden" name="payment_type" id="payType" value="cash"/>
                    <div id="fHiddens"></div>
                    <button type="submit" class="cord-btn" id="oBtn" disabled>
                        ✓ Buyurtmani qabul qilish
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- DRINK MODAL --}}
    <div class="mo" id="mo" onclick="moOverlay(event)">
        <div class="mo-box" onclick="event.stopPropagation()">
            <div class="mo-hero" id="moHero"><span id="moEmoji"></span>
                <div class="mo-hero-grad"></div>
                <div class="mo-hero-txt">
                    <div class="mo-hero-name" id="moName"></div>
                    <div class="mo-hero-desc" id="moDesc"></div>
                </div>
            </div>
            <div class="mo-body">
                <div class="mo-stitle">Razmer tanlang</div>
                <div class="mo-sizes" id="moSizes"></div>
                <div class="mo-stitle">Miqdor</div>
                <div class="mo-qty">
                    <span class="mo-qty-lbl">Nechta?</span>
                    <button class="mo-qbtn" type="button" onclick="mqChange(-1)">−</button>
                    <span class="mo-qnum" id="moQty">1</span>
                    <button class="mo-qbtn" type="button" onclick="mqChange(1)">+</button>
                </div>
                @if($additions->count())
                    <div class="mo-stitle">Qo'shimchalar <span style="font-weight:300;text-transform:none;letter-spacing:0;font-size:11px">(ixtiyoriy)</span></div>
                    <div class="mo-adds">
                        @php $aico = ['Muz' => '🧊', 'Sirop' => '🍯', 'Asal' => '🍯', 'Limon' => '🍋', 'Sut' => '🥛', 'Shakar' => '🍬', 'Krem' => '🍦', 'Vanil' => '🌼']; @endphp
                        @foreach($additions as $add)
                            <div class="mo-add" id="madd{{$add->id}}" onclick="maToggle({{$add->id}},'{{addslashes($add->name)}}',{{$add->price}})">
                                <div class="mo-add-chk" id="machk{{$add->id}}"></div>
                                <span class="mo-add-ico">{{$aico[$add->name] ?? '✨'}}</span>
                                <span class="mo-add-name">{{$add->name}}</span>
                                <span class="mo-add-price">+{{number_format($add->price)}} so'm</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="mo-foot">
                <button class="mo-cancel" type="button" onclick="moClose()">Bekor</button>
                <button class="mo-confirm" type="button" id="moBtn" onclick="maConfirm()" disabled>Razmer tanlang</button>
            </div>
        </div>
    </div>

    {{-- PRODUCT MODAL --}}
    <div class="mo" id="pmo" onclick="pmoOverlay(event)">
        <div class="mo-box" onclick="event.stopPropagation()">
            <div class="mo-hero" id="pmoHero"><span id="pmoEmoji">📦</span></div>
            <div class="mo-body">
                <div style="font-family:'Playfair Display',serif;font-size:20px;color:var(--cdk);margin-bottom:6px;" id="pmoName"></div>
                <div style="font-size:13px;color:var(--muted);margin-bottom:20px;" id="pmoStock"></div>
                <div class="mo-stitle">Miqdor</div>
                <div class="mo-qty">
                    <span class="mo-qty-lbl">Nechta?</span>
                    <button class="mo-qbtn" type="button" onclick="pmqChange(-1)">−</button>
                    <span class="mo-qnum" id="pmoQty">1</span>
                    <button class="mo-qbtn" type="button" onclick="pmqChange(1)">+</button>
                </div>
            </div>
            <div class="mo-foot">
                <button class="mo-cancel" type="button" onclick="pmoClose()">Bekor</button>
                <button class="mo-confirm" type="button" id="pmoBtn" onclick="pmaConfirm()">Qo'shish</button>
            </div>
        </div>
    </div>

    {{-- Drink data --}}
    <script id="drinksData" type="application/json">
    @php
        $allDrinks = collect();
        foreach ($drinks as $cd) {
            $allDrinks = $allDrinks->merge($cd);
        }
        echo json_encode($allDrinks->map(fn($d) => [
            'id' => $d->id,
            'name' => $d->name,
            'desc' => $d->description ?? null,
            'photo' => $d->photo ? Storage::url($d->photo) : null,
            'type' => $d->type,
            'sizes' => $d->sizes->map(fn($s) => ['id' => $s->id, 'label' => $s->label, 'ml' => $s->ml, 'price' => $s->price])->values(),
        ])->keyBy('id'));
    @endphp
    </script>
@endsection

@section('scripts')
    <script>
    const DRINKS = JSON.parse(document.getElementById('drinksData').textContent);
    const EMOJIS = {kofe:'☕',choy:'🍵',moxito:'🧃',boshqa:'🥤'};

    let cart = [];
    // drink modal state
    let mDrink=null,mSize=null,mQty=1,mAdds=[];
    // product modal state
    let pDrink=null,pQty=1,pStock=0;

    // ── TABS ──
    function switchSec(key,el){
        document.querySelectorAll('.bl-sec').forEach(s=>s.classList.remove('on'));
        document.querySelectorAll('.bl-tab').forEach(t=>t.classList.remove('on'));
        document.getElementById('sec-'+key)?.classList.add('on');
        el.classList.add('on');
    }

    // ── DRINK MODAL ──
    function openModal(id){
        const d=DRINKS[id]; if(!d)return;
        mDrink=d; mSize=null; mQty=1; mAdds=[];
        // hero
        const h=document.getElementById('moHero');
        // clear old img
        h.querySelectorAll('img').forEach(e=>e.remove());
        document.getElementById('moEmoji').textContent='';
        if(d.photo){
            const img=document.createElement('img');
            img.src=d.photo;
            h.insertBefore(img,h.firstChild);
        } else {
            document.getElementById('moEmoji').textContent=EMOJIS[d.type]||'☕';
        }
        document.getElementById('moName').textContent=d.name;
        document.getElementById('moDesc').textContent=d.desc||'';
        // sizes
        const sc=document.getElementById('moSizes'); sc.innerHTML='';
        d.sizes.forEach(sz=>{
            const el=document.createElement('div');
            el.className='mo-sz'; el.dataset.szId=sz.id;
            el.innerHTML=`<div class="mo-sz-chk">✓</div><div class="mo-sz-lbl">${sz.label}</div><div class="mo-sz-ml">${sz.ml} ml</div><div class="mo-sz-price">${sz.price.toLocaleString()} so'm</div>`;
            el.addEventListener('click',()=>mSelSize(sz));
            sc.appendChild(el);
        });
        // reset adds
        document.querySelectorAll('.mo-add').forEach(e=>e.classList.remove('on'));
        document.querySelectorAll('[id^="machk"]').forEach(e=>e.textContent='');
        document.getElementById('moQty').textContent=1;
        mRefBtn();
        document.getElementById('mo').classList.add('on');
        document.body.style.overflow='hidden';
    }
    function mSelSize(sz){
        mSize=sz;
        document.querySelectorAll('.mo-sz').forEach(e=>e.classList.remove('on'));
        document.querySelector(`.mo-sz[data-sz-id="${sz.id}"]`)?.classList.add('on');
        mRefBtn();
    }
    function mqChange(d){ mQty=Math.max(1,mQty+d); document.getElementById('moQty').textContent=mQty; mRefBtn(); }
    function maToggle(id,name,price){
        const idx=mAdds.findIndex(a=>a.id===id);
        const el=document.getElementById('madd'+id);
        const chk=document.getElementById('machk'+id);
        if(idx>=0){mAdds.splice(idx,1);el.classList.remove('on');chk.textContent='';}
        else{mAdds.push({id,name,price});el.classList.add('on');chk.textContent='✓';}
        mRefBtn();
    }
    function mRefBtn(){
        const btn=document.getElementById('moBtn');
        if(!mSize){btn.disabled=true;btn.textContent='Razmer tanlang';return;}
        btn.disabled=false;
        const total=(mSize.price+mAdds.reduce((s,a)=>s+a.price,0))*mQty;
        btn.textContent=`+ Qo'shish — ${total.toLocaleString()} so'm`;
    }
    function maConfirm(){
        if(!mSize)return;
        const key=mAdds.map(a=>a.id).sort().join(',');
        const ex=cart.find(i=>i.type==='drink'&&i.id===mDrink.id&&i.sizeId===mSize.id&&i.additions.map(a=>a.id).sort().join(',')===key);
        if(ex){ex.count+=mQty;}
        else{cart.push({type:'drink',id:mDrink.id,name:mDrink.name,sizeId:mSize.id,sizeLabel:mSize.label,ml:mSize.ml,price:mSize.price,count:mQty,additions:[...mAdds]});}
        moClose(); renderCart();
    }
    function moClose(){document.getElementById('mo').classList.remove('on');document.body.style.overflow='';}
    function moOverlay(e){if(e.target===document.getElementById('mo'))moClose();}

    // ── PRODUCT MODAL ──
    function openProdModal(id,name,price,stock){
        pDrink={id,name,price}; pQty=1; pStock=stock;
        const h=document.getElementById('pmoHero');
        h.querySelectorAll('img').forEach(e=>e.remove());
        document.getElementById('pmoEmoji').textContent='📦';
        document.getElementById('pmoName').textContent=name;
        document.getElementById('pmoStock').textContent='Zaxira: '+stock+' dona';
        document.getElementById('pmoQty').textContent=1;
        pRefBtn();
        document.getElementById('pmo').classList.add('on');
        document.body.style.overflow='hidden';
    }
    function pmqChange(d){ pQty=Math.max(1,Math.min(pStock||999,pQty+d)); document.getElementById('pmoQty').textContent=pQty; pRefBtn(); }
    function pRefBtn(){
        const btn=document.getElementById('pmoBtn');
        const total=pDrink.price*pQty;
        btn.textContent=`+ Qo'shish — ${total.toLocaleString()} so'm`;
    }
    function pmaConfirm(){
        const ex=cart.find(i=>i.type==='product'&&i.id===pDrink.id);
        if(ex){ex.count=Math.min(pStock||999,ex.count+pQty);}
        else{cart.push({type:'product',id:pDrink.id,name:pDrink.name,price:pDrink.price,count:pQty,additions:[],stock:pStock});}
        pmoClose(); renderCart();
    }
    function pmoClose(){document.getElementById('pmo').classList.remove('on');document.body.style.overflow='';}
    function pmoOverlay(e){if(e.target===document.getElementById('pmo'))pmoClose();}

    // ── CART RENDER ──
    function renderCart(){
        const body=document.getElementById('cBody');
        const empty=document.getElementById('cEmpty');
        const total=cart.reduce((s,i)=>s+(i.price+i.additions.reduce((a,b)=>a+b.price,0))*i.count,0);
        const count=cart.reduce((s,i)=>s+i.count,0);
        document.getElementById('cBadge').textContent=count;
        document.getElementById('oBtn').disabled=count===0;
        if(!cart.length){
            body.innerHTML=''; body.appendChild(empty); empty.style.display='flex';
            buildHiddens(); return;
        }
        empty.style.display='none'; body.innerHTML='';
        cart.forEach((item,idx)=>{
            const lineP=(item.price+item.additions.reduce((s,a)=>s+a.price,0))*item.count;
            const sTag=item.sizeLabel?`<span class="ci-size">${item.sizeLabel}·${item.ml}ml</span>`:'';
            const addsH=item.additions.length
                ?`<div class="ci-adds">${item.additions.map((a,ai)=>`<span class="ci-add">${a.name}<button class="ci-add-rm" data-idx="${idx}" data-aid="${a.id}">×</button></span>`).join('')}</div>`
                :'';
            const metaH=item.type==='product'
                ?`<div class="ci-meta"><div class="ci-qty"><button class="ci-qbtn" data-idx="${idx}" data-d="-1">−</button><span class="ci-qnum">${item.count}</span><button class="ci-qbtn" data-idx="${idx}" data-d="1">+</button></div><span class="ci-price">${lineP.toLocaleString()} so'm</span></div>`
                :`<div class="ci-meta"><span class="ci-count">${item.count} dona</span><span class="ci-price">${lineP.toLocaleString()} so'm</span></div>`;
            const div=document.createElement('div');
            div.className='ci';
            div.innerHTML=`<div class="ci-top"><span class="ci-name">${item.name}${sTag}</span><button class="ci-rm" data-idx="${idx}">×</button></div>${metaH}${addsH}`;
            body.appendChild(div);
        });
        const tot=document.createElement('div');
        tot.innerHTML=`<div class="cdivider"></div><div class="ctotal"><span class="ctotal-lbl">Jami</span><span class="ctotal-val">${total.toLocaleString()} so'm</span></div>`;
        body.appendChild(tot);
        buildHiddens();
    }

    // ── EVENT DELEGATION for cart buttons ──
    document.getElementById('cBody').addEventListener('click', function(e){
        // Remove item
        const rm = e.target.closest('.ci-rm');
        if(rm){ cart.splice(+rm.dataset.idx,1); renderCart(); return; }
        // Qty change
        const qb = e.target.closest('.ci-qbtn');
        if(qb){ const i=+qb.dataset.idx,d=+qb.dataset.d; cart[i].count=Math.max(1,cart[i].count+d); renderCart(); return; }
        // Remove addition
        const ar = e.target.closest('.ci-add-rm');
        if(ar){ const i=+ar.dataset.idx,aid=+ar.dataset.aid; cart[i].additions=cart[i].additions.filter(a=>a.id!==aid); renderCart(); return; }
    });

    function clearCart(){ cart=[]; renderCart(); }

    // ── PAYMENT ──
    function setPay(t){
        document.getElementById('payType').value=t;
        document.getElementById('btnCash').classList.toggle('on',t==='cash');
        document.getElementById('btnCard').classList.toggle('on',t==='card');
    }

    // ── FORM HIDDENS ──
    function buildHiddens(){
        const c=document.getElementById('fHiddens'); c.innerHTML='';
        let di=0,pi=0;
        cart.forEach(item=>{
            if(item.type==='drink'){
                c.innerHTML+=`<input type="hidden" name="drinks[${di}][drink_id]" value="${item.id}">`;
                c.innerHTML+=`<input type="hidden" name="drinks[${di}][size_id]" value="${item.sizeId}">`;
                c.innerHTML+=`<input type="hidden" name="drinks[${di}][count]" value="${item.count}">`;
                item.additions.forEach(a=>{c.innerHTML+=`<input type="hidden" name="drinks[${di}][additions][]" value="${a.id}">`;});
                di++;
            } else {
                c.innerHTML+=`<input type="hidden" name="products[${pi}][product_id]" value="${item.id}">`;
                c.innerHTML+=`<input type="hidden" name="products[${pi}][count]" value="${item.count}">`;
                pi++;
            }
        });
    }

    document.addEventListener('keydown',e=>{if(e.key==='Escape'){moClose();pmoClose();}});
    </script>
@endsection