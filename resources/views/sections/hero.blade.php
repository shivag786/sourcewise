<section id="top" style="position:relative; background:#0B1320; color:#F6F3EC; overflow:hidden">
    <img class="kb" src="{{ asset('images/image-05.jpg') }}" alt="" aria-hidden="true" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:0.42">
    <div aria-hidden="true" style="position:absolute; inset:0; background:linear-gradient(90deg, rgba(11,19,32,0.97) 0%, rgba(11,19,32,0.88) 45%, rgba(11,19,32,0.55) 100%)"></div>

    <div style="position:relative; z-index:2; max-width:1240px; margin:0 auto; padding:170px 28px 104px; display:flex; flex-wrap:wrap; gap:64px; align-items:center">

        {{-- LEFT --}}
        <div style="flex:1 1 560px; min-width:0">
            <div class="up" style="display:inline-flex; align-items:center; gap:12px; font-size:12.5px; font-weight:600; letter-spacing:0.18em; text-transform:uppercase; color:#F2711C">
                <span style="width:36px; height:1px; background:#F2711C"></span>London-registered · Delivering from India since 2018
            </div>

            <h1 class="up d1 h1 font-display" style="font-weight:800; font-size:76px; line-height:1.0; letter-spacing:-0.035em; margin:26px 0">
                Dedicated Offshore Staffing for <em style="color:#F2711C">UK Businesses</em>
            </h1>

            <p class="up d2" style="font-size:19px; line-height:1.65; color:#C9CFD9; margin:0 0 36px; max-width:580px">
                Accountants, developers, marketers, support agents and admin professionals who work only for you, on UK hours. You interview and choose. We employ, equip and manage them.
            </p>

            <div class="up d3" style="display:flex; gap:14px; flex-wrap:wrap; margin-bottom:56px">
                <a class="btn" href="#get-started" style="background:#F2711C; color:#0B1320; text-decoration:none; padding:17px 30px; border-radius:999px; font-weight:600; font-size:16px; min-height:54px; display:inline-flex; align-items:center; gap:10px">Find your professional <span aria-hidden="true">→</span></a>
                <a class="ghost" href="#services" style="color:#F6F3EC; text-decoration:none; padding:17px 30px; border-radius:999px; font-weight:600; font-size:16px; min-height:54px; display:inline-flex; align-items:center; border:1px solid rgba(246,243,236,0.35)">Explore services</a>
            </div>

            @php
                $stats = [
                    ['6', 'departments covered'],
                    ['UK hours', 'live overlap, every day'],
                    ['30 days', 'free replacement'],
                    ['£0', 'placement or setup fee'],
                ];
            @endphp
            <div class="up d4" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(130px, 1fr)); border-top:1px solid rgba(246,243,236,0.16); max-width:640px">
                @foreach ($stats as [$value, $label])
                    <div style="padding:22px {{ $loop->last ? '0' : '18px' }} 0 0">
                        <div class="font-display" style="font-size:32px; color:#F6F3EC; font-weight:700">{{ $value }}</div>
                        <div style="font-size:13px; color:#A7B0BF; margin-top:4px">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- LEAD FORM --}}
        <div id="get-started" class="up d2" style="flex:1 1 400px; min-width:0; max-width:470px; scroll-margin-top:40px">
            <div style="background:rgba(246,243,236,0.97); color:#0B1320; border-radius:26px; padding:34px; box-shadow:0 50px 100px -40px rgba(0,0,0,0.7); border:1px solid rgba(242,113,28,0.45)">

                @if (session('lead_email'))
                    {{-- SUCCESS STATE --}}
                    @php $r = session('lead_role'); @endphp
                    <div class="up" style="display:flex; flex-direction:column; gap:16px">
                        <div style="width:54px; height:54px; border-radius:50%; border:1.5px solid #F2711C; display:flex; align-items:center; justify-content:center">
                            <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="#C4520A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h2 class="font-display" style="font-weight:700; font-size:28px; margin:0; letter-spacing:-0.02em">Thank you. Your profiles are being prepared.</h2>
                        <p style="margin:0; font-size:15px; color:#4A5466; line-height:1.6">
                            We'll email matching <strong style="color:#0B1320">{{ $r && !str_starts_with($r, 'Not sure') ? $r : 'professional' }}</strong> profiles to {{ session('lead_email') }}. Prefer to talk it through?
                        </p>
                        <a class="btn" href="https://calendly.com/" style="text-align:center; background:#0B1320; color:#F6F3EC; text-decoration:none; font-weight:600; border-radius:999px; padding:17px; min-height:54px">Book a 20-minute consultation</a>
                        <a href="https://wa.me/" style="text-align:center; color:#0B1320; text-decoration:none; font-weight:600; border-radius:999px; padding:15px; border:1px solid #D9D4CA; min-height:50px">Message us on WhatsApp</a>
                    </div>
                @else
                    {{-- FORM STATE --}}
                    <form method="POST" action="{{ route('lead.store') }}" novalidate style="display:flex; flex-direction:column; gap:18px">
                        @csrf

                        <div>
                            <div style="font-size:12px; font-weight:600; letter-spacing:0.16em; text-transform:uppercase; color:#C4520A; margin-bottom:10px">Free · No commitment</div>
                            <h2 class="font-display" style="font-weight:700; font-size:28px; line-height:1.15; margin:0; letter-spacing:-0.02em">Tell us who you need. Get 3 matching profiles.</h2>
                        </div>

                        <label style="display:flex; flex-direction:column; gap:7px; font-size:13.5px; font-weight:600">Role
                            <select name="role" id="lead-role" style="font:inherit; font-weight:400; font-size:15px; padding:13px 14px; border-radius:12px; border:1px solid #D9D4CA; background:#FFFFFF; min-height:48px; color:#0B1320">
                                <option value="">Choose a role…</option>
                                @foreach (config('sourcewise.departments') as $dept)
                                    <optgroup label="{{ $dept['label'] }}">
                                        @foreach ($dept['roles'] as $role)
                                            <option value="{{ $role }}" @selected(old('role') === $role)>{{ $role }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                                <option value="Not sure yet — I'd like advice" @selected(old('role') === "Not sure yet — I'd like advice")>Not sure yet — I'd like advice</option>
                            </select>
                        </label>

                        <div style="display:flex; flex-direction:column; gap:7px">
                            <span style="font-size:13.5px; font-weight:600">Team size</span>
                            <div style="display:flex; gap:8px">
                                @foreach (['1' => '1', '2-5' => '2–5', '6+' => '6+'] as $val => $label)
                                    <label class="size-opt">
                                        <input type="radio" name="team_size" value="{{ $val }}" @checked(old('team_size', '1') === $val)>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <label style="display:flex; flex-direction:column; gap:7px; font-size:13.5px; font-weight:600">Work email
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="you@company.co.uk" autocomplete="email" style="font:inherit; font-weight:400; font-size:15px; padding:13px 14px; border-radius:12px; border:1px solid #D9D4CA; background:#FFFFFF; min-height:48px">
                        </label>

                        @if ($errors->any())
                            <p role="alert" style="margin:-6px 0 0; font-size:13px; color:#A12A1E">
                                {{ $errors->first('role') ?: $errors->first('email') ?: $errors->first() }}
                            </p>
                        @endif

                        <button class="btn" type="submit" style="font:inherit; font-weight:600; font-size:16px; background:#0B1320; color:#F6F3EC; border:0; border-radius:999px; min-height:56px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:10px">
                            Get matching profiles <span aria-hidden="true" style="color:#F2711C">→</span>
                        </button>

                        <p style="margin:0; font-size:12.5px; color:#4A5466; text-align:center; line-height:1.5">
                            A specialist replies within 15 minutes, 9am–6pm UK.<br>Your details are never shared.
                        </p>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- TRUST STRIP --}}
    <div style="position:relative; z-index:2; border-top:1px solid rgba(246,243,236,0.12); background:rgba(11,19,32,0.6); backdrop-filter:blur(10px)">
        <div style="max-width:1240px; margin:0 auto; padding:22px 28px; display:flex; align-items:center; gap:40px; flex-wrap:wrap">
            <div style="display:flex; gap:28px; flex-wrap:wrap; font-size:13px; color:#C9CFD9; flex:0 0 auto">
                <span style="display:inline-flex; gap:8px; align-items:center">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.4 9.4-8 11-4.6-1.6-8-6-8-11V5z" fill="none" stroke="#F2711C" stroke-width="1.8"/></svg>
                    Member, London Chamber of Commerce
                </span>
                <span>UK Company No. {{ config('sourcewise.company_no') }}</span>
                <span>UK GDPR data agreement as standard</span>
            </div>

            <div style="flex:1 1 300px; min-width:0; overflow:hidden; border-left:1px solid rgba(246,243,236,0.16); padding-left:32px">
                <div class="mq mq2 font-display" style="font-size:19px; color:#F6F3EC; white-space:nowrap; font-weight:500">
                    @for ($i = 0; $i < 2; $i++)
                        <span>Trusted by</span>
                        @foreach (config('sourcewise.clients') as $client)
                            <span style="color:#F2711C">{{ $client }}</span><span>·</span>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>
    </div>
</section>