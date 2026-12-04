@props(['arrival' => false])

<div
    class="lobcorp-transition{{ $arrival ? ' is-arrival' : '' }}"
    data-lobcorp-transition
    data-arrival="{{ $arrival ? 'true' : 'false' }}"
    aria-hidden="{{ $arrival ? 'false' : 'true' }}"
    @unless ($arrival) hidden @endunless
>
    <section class="lobcorp-monitor" aria-label="Lobotomy Corporation facility terminal">
        <div class="lobcorp-monitor__bezel">
            <div class="lobcorp-monitor__status-bar">
                <span class="lobcorp-monitor__indicator" aria-hidden="true"></span>
                <span>LOBOTOMY CORPORATION <span aria-hidden="true">/</span> FACILITY NETWORK</span>
                <span class="lobcorp-monitor__unit">TERMINAL 01</span>
            </div>

            <div class="lobcorp-monitor__screen">
                <div class="lobcorp-monitor__scanlines" aria-hidden="true"></div>

                <header class="lobcorp-terminal__header">
                    <img src="{{ asset('images/icons/lobotomy-corporation.png') }}" alt="" data-terminal-logo>
                    <div>
                        <p class="lobcorp-terminal__eyebrow">LOBOTOMY CORPORATION</p>
                        <h2>Facility Archive Terminal</h2>
                    </div>
                </header>

                <div class="lobcorp-terminal__output" data-terminal-output>
                    @if ($arrival)
                        <p class="lobcorp-terminal__line is-visible is-confirmed">
                            <span class="lobcorp-terminal__line-copy">FACILITY POWER GRID ONLINE</span>
                            <span class="lobcorp-terminal__line-result" aria-hidden="true">[ OK ]</span>
                        </p>
                        <p class="lobcorp-terminal__line is-visible is-confirmed">
                            <span class="lobcorp-terminal__line-copy">CONTAINMENT NETWORK VERIFIED</span>
                            <span class="lobcorp-terminal__line-result" aria-hidden="true">[ OK ]</span>
                        </p>
                        <p class="lobcorp-terminal__line is-visible is-confirmed">
                            <span class="lobcorp-terminal__line-copy">COMMUNITY ARCHIVE MOUNTED</span>
                            <span class="lobcorp-terminal__line-result" aria-hidden="true">[ OK ]</span>
                        </p>
                        <p class="lobcorp-terminal__line is-visible is-confirmed">
                            <span class="lobcorp-terminal__line-copy">DISCUSSION FEED READY</span>
                            <span class="lobcorp-terminal__line-result" aria-hidden="true">[ OK ]</span>
                        </p>
                    @else
                        <p class="lobcorp-terminal__line" data-boot-line hidden>
                            <span class="lobcorp-terminal__line-copy" data-line-copy="FACILITY POWER GRID ONLINE"></span>
                            <span class="lobcorp-terminal__line-result" data-line-result aria-hidden="true" hidden>[ OK ]</span>
                        </p>
                        <p class="lobcorp-terminal__line" data-boot-line hidden>
                            <span class="lobcorp-terminal__line-copy" data-line-copy="CONTAINMENT NETWORK VERIFIED"></span>
                            <span class="lobcorp-terminal__line-result" data-line-result aria-hidden="true" hidden>[ OK ]</span>
                        </p>
                        <p class="lobcorp-terminal__line" data-boot-line hidden>
                            <span class="lobcorp-terminal__line-copy" data-line-copy="COMMUNITY ARCHIVE MOUNTED"></span>
                            <span class="lobcorp-terminal__line-result" data-line-result aria-hidden="true" hidden>[ OK ]</span>
                        </p>
                        <p class="lobcorp-terminal__line" data-boot-line hidden>
                            <span class="lobcorp-terminal__line-copy" data-line-copy="DISCUSSION FEED READY"></span>
                            <span class="lobcorp-terminal__line-result" data-line-result aria-hidden="true" hidden>[ OK ]</span>
                        </p>
                    @endif
                </div>

                <p class="lobcorp-terminal__status" data-terminal-status role="status" aria-live="polite">
                    {{ $arrival ? 'Connection established.' : 'Awaiting operator input.' }}
                </p>

                <div class="lobcorp-terminal__progress" aria-hidden="true">
                    <span></span>
                </div>
            </div>

            <div class="lobcorp-monitor__footer" aria-hidden="true">
                <span>LC CENTRAL COMMAND</span>
                <span class="lobcorp-monitor__power">POWER <i></i></span>
            </div>
        </div>
        <p class="lobcorp-monitor__caption" aria-hidden="true">INITIALIZING FACILITY DISPLAY</p>
    </section>
</div>
