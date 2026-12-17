@php
    $currentStep = (int) ($currentStep ?? 1);
    $steps = [
        1 => ['label' => 'Catalog', 'route' => route('inventory-items.index')],
        2 => ['label' => 'Cek Barang', 'route' => route('loan-cart.index')],
        3 => ['label' => 'Konfirmasi Checkout', 'route' => route('loan-requests.create')],
    ];
@endphp

<nav class="checkout-steps" aria-label="Tahapan peminjaman">
    <ol class="checkout-steps-list">
        @foreach ($steps as $number => $step)
            @php
                $isDone = $number < $currentStep;
                $isActive = $number === $currentStep;
                $stateClass = $isDone ? 'is-done' : ($isActive ? 'is-active' : 'is-upcoming');
            @endphp
            <li class="checkout-step {{ $stateClass }}" @if ($isActive) aria-current="step" @endif>
                @if ($isDone)
                    <a class="checkout-step-inner" href="{{ $step['route'] }}">
                        <span class="checkout-step-marker" aria-hidden="true">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="checkout-step-copy">
                            <small>Langkah {{ $number }}</small>
                            <strong>{{ $step['label'] }}</strong>
                        </span>
                    </a>
                @else
                    <div class="checkout-step-inner">
                        <span class="checkout-step-marker" aria-hidden="true">{{ $number }}</span>
                        <span class="checkout-step-copy">
                            <small>Langkah {{ $number }}</small>
                            <strong>{{ $step['label'] }}</strong>
                        </span>
                    </div>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

@once
    @push('styles')
        <style>
            .checkout-steps {
                background: var(--surface);
                border: 1px solid var(--line);
                border-radius: 12px;
                padding: 14px 18px;
                margin-bottom: 18px;
                box-shadow: var(--shadow);
            }
            .checkout-steps-list {
                list-style: none;
                margin: 0;
                padding: 0;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
            }
            .checkout-step {
                position: relative;
                min-width: 0;
            }
            .checkout-step:not(:last-child)::after {
                content: "";
                position: absolute;
                top: 17px;
                left: calc(34px + 12px);
                right: 0;
                height: 2px;
                background: var(--line);
                pointer-events: none;
            }
            .checkout-step.is-done:not(:last-child)::after {
                background: var(--success);
            }
            .checkout-step-inner {
                position: relative;
                z-index: 1;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                max-width: 100%;
                padding-right: 12px;
                background: var(--surface);
                color: var(--muted);
            }
            a.checkout-step-inner:hover .checkout-step-copy strong {
                color: var(--teal);
            }
            .checkout-step-marker {
                width: 34px;
                height: 34px;
                border-radius: 999px;
                border: 2px solid var(--line);
                background: var(--surface-2);
                color: var(--muted);
                display: grid;
                place-items: center;
                font-size: 13px;
                font-weight: 800;
                flex: none;
            }
            .checkout-step-copy {
                display: grid;
                gap: 1px;
                min-width: 0;
            }
            .checkout-step-copy small {
                font-size: 10px;
                font-weight: 700;
                letter-spacing: .04em;
                text-transform: uppercase;
                color: var(--muted);
            }
            .checkout-step-copy strong {
                font-size: 13px;
                line-height: 1.25;
                color: var(--muted);
                overflow-wrap: anywhere;
            }
            .checkout-step.is-done .checkout-step-marker {
                border-color: var(--success);
                background: var(--success-soft);
                color: var(--success);
            }
            .checkout-step.is-done .checkout-step-copy strong {
                color: var(--text);
            }
            .checkout-step.is-active .checkout-step-marker {
                border-color: var(--navy);
                background: var(--navy);
                color: #fff;
            }
            .checkout-step.is-active .checkout-step-copy small {
                color: var(--teal);
            }
            .checkout-step.is-active .checkout-step-copy strong {
                color: var(--navy);
            }
            html[data-theme="dark"] .checkout-step.is-active .checkout-step-marker {
                border-color: var(--teal);
                background: var(--teal);
                color: #103B52;
            }
            html[data-theme="dark"] .checkout-step.is-active .checkout-step-copy strong {
                color: var(--text);
            }
            @media (max-width: 640px) {
                .checkout-steps {
                    padding: 12px 10px;
                }
                .checkout-steps-list {
                    gap: 6px;
                }
                .checkout-step:not(:last-child)::after {
                    top: 15px;
                    left: calc(50% + 18px);
                    right: calc(-50% + 18px);
                }
                .checkout-step-inner {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    text-align: center;
                    gap: 6px;
                    padding-right: 0;
                    background: transparent;
                }
                .checkout-step-marker {
                    width: 30px;
                    height: 30px;
                    font-size: 12px;
                }
                .checkout-step-copy small {
                    display: none;
                }
                .checkout-step-copy strong {
                    font-size: 11px;
                }
            }
        </style>
    @endpush
@endonce
