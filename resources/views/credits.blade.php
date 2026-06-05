@extends('layouts.app')

@section('content')
<link href="{{ asset('css/cred.css') }}" rel="stylesheet">

@php
    $fmt = function ($value, $decimals = 2) {
        return $value === null ? '—' : number_format($value, $decimals, '.', ' ');
    };
@endphp

<div class="credits-page-wrap">
    <div class="credits-page">
        <div class="credits-hero">
            <h1>Кредитные продукты</h1>
            <p>Расчёт полной стоимости кредита и оформление заявки</p>
        </div>

        @if(session('saved'))
            <div class="credits-alert">Данные заявки сохранены</div>
        @endif

        <form method="POST" action="{{ route('credits') }}">
            @csrf

            <div class="credits-layout">
                <div class="credits-layout__main">
                    <section class="credits-section credits-section--main">
                        <div class="credits-section__header">Банк · Кредиты</div>
                        <div class="credits-section__body">
                            <h2 class="credits-section__title">Кредитные параметры</h2>

                            <div class="credits-field credits-field--full">
                                <label class="credits-label" for="purpose">Цель кредита</label>
                                <input class="credits-input" type="text" id="purpose" name="purpose"
                                       value="{{ old('purpose', $data['purpose']) }}" placeholder="">
                            </div>

                            <div class="credits-grid">
                                <div class="credits-field">
                                    <label class="credits-label" for="amount">Сумма кредита</label>
                                    <input class="credits-input" type="text" id="amount" name="amount"
                                           value="{{ old('amount', $data['amount']) }}" placeholder="">
                                </div>
                                <div class="credits-field">
                                    <label class="credits-label" for="currency">Валюта кредита</label>
                                    <select class="credits-select" id="currency" name="currency">
                                        <option value="" {{ old('currency', $data['currency']) === '' ? 'selected' : '' }}></option>
                                        <option value="RUB" {{ old('currency', $data['currency']) === 'RUB' ? 'selected' : '' }}>РУБ</option>
                                        <option value="USD" {{ old('currency', $data['currency']) === 'USD' ? 'selected' : '' }}>USD</option>
                                        <option value="EUR" {{ old('currency', $data['currency']) === 'EUR' ? 'selected' : '' }}>EUR</option>
                                    </select>
                                </div>
                                <div class="credits-field">
                                    <label class="credits-label" for="term">Срок (месяцы)</label>
                                    <input class="credits-input" type="text" id="term" name="term"
                                           value="{{ old('term', $data['term']) }}" placeholder="">
                                </div>
                                <div class="credits-field">
                                    <label class="credits-label" for="rate">Процентная ставка (% годовых)</label>
                                    <input class="credits-input" type="text" id="rate" name="rate"
                                           value="{{ old('rate', $data['rate']) }}" placeholder="">
                                </div>
                                <div class="credits-field">
                                    <label class="credits-label" for="penalty">Неустойка (% годовых)</label>
                                    <input class="credits-input" type="text" id="penalty" name="penalty"
                                           value="{{ old('penalty', $data['penalty']) }}" placeholder="">
                                </div>
                                <div class="credits-field">
                                    <label class="credits-label" for="category">Категория товаров/услуг</label>
                                    <select class="credits-select" id="category" name="category">
                                        <option value="" {{ old('category', $data['category']) === '' ? 'selected' : '' }}></option>
                                        <option value="15" {{ old('category', $data['category']) === '15' ? 'selected' : '' }}>Техника и электроника</option>
                                        <option value="10" {{ old('category', $data['category']) === '10' ? 'selected' : '' }}>Потребительские товары</option>
                                        <option value="20" {{ old('category', $data['category']) === '20' ? 'selected' : '' }}>Образование</option>
                                        <option value="25" {{ old('category', $data['category']) === '25' ? 'selected' : '' }}>Ремонт</option>
                                    </select>
                                </div>
                                <div class="credits-field">
                                    <label class="credits-label" for="total_cost">Общая стоимость товаров/услуг (руб)</label>
                                    <input class="credits-input" type="text" id="total_cost" name="total_cost"
                                           value="{{ old('total_cost', $data['total_cost']) }}" placeholder="">
                                </div>
                                <div class="credits-field">
                                    <label class="credits-label" for="down_payment">Первоначальный взнос (руб)</label>
                                    <input class="credits-input" type="text" id="down_payment" name="down_payment"
                                           value="{{ old('down_payment', $data['down_payment']) }}" placeholder="">
                                </div>
                            </div>

                            <div class="credits-summary">
                                <div class="credits-summary__card">
                                    <div class="credits-summary__label">Полная стоимость кредита</div>
                                    <div class="credits-summary__value">
                                        @if($calc && $calc['psk_percent'] !== null)
                                            {{ number_format($calc['psk_percent'], 1, ',', '') }} %
                                        @else
                                            —
                                        @endif
                                    </div>
                                    <div class="credits-summary__sub">
                                        @if($calc && $calc['total_paid'] !== null)
                                            {{ $fmt($calc['total_paid']) }} руб
                                        @else
                                            —
                                        @endif
                                    </div>
                                </div>
                                <div class="credits-summary__card">
                                    <div class="credits-summary__label">Переплата (руб.)</div>
                                    <div class="credits-summary__value">
                                        @if($calc && $calc['overpayment'] !== null)
                                            {{ $fmt($calc['overpayment']) }} руб
                                        @else
                                            —
                                        @endif
                                    </div>
                                    <div class="credits-summary__sub">за весь срок</div>
                                </div>
                                <div class="credits-summary__card">
                                    <div class="credits-summary__label">Ежемесячный платёж</div>
                                    <div class="credits-summary__value">
                                        @if($calc && $calc['monthly'] !== null)
                                            {{ $fmt($calc['monthly']) }} руб
                                        @else
                                            —
                                        @endif
                                    </div>
                                    <div class="credits-summary__sub">приблизительный</div>
                                </div>
                            </div>

                            <div class="credits-actions--calc">
                                <button type="submit" name="recalculate" value="1" class="credits-btn credits-btn--primary">
                                    Пересчитать ПСК
                                </button>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="credits-layout__aside">
                    <section class="credits-section">
                        <div class="credits-section__header">Банк · Кредиты</div>
                        <div class="credits-section__body">
                            <h2 class="credits-section__title">Обеспечение</h2>

                            <div class="credits-field">
                                <label class="credits-label" for="collateral_item">Предмет залога</label>
                                <input class="credits-input" type="text" id="collateral_item" name="collateral_item"
                                       value="{{ old('collateral_item', $data['collateral_item']) }}" placeholder="">
                            </div>
                            <div class="credits-field">
                                <label class="credits-label" for="storage_location">Место хранения</label>
                                <input class="credits-input" type="text" id="storage_location" name="storage_location"
                                       value="{{ old('storage_location', $data['storage_location']) }}" placeholder="">
                            </div>
                            <div class="credits-field">
                                <label class="credits-label" for="collateral_owner">Владелец залога (ФИО/организация)</label>
                                <input class="credits-input" type="text" id="collateral_owner" name="collateral_owner"
                                       value="{{ old('collateral_owner', $data['collateral_owner']) }}" placeholder="">
                            </div>
                        </div>
                    </section>

                    <section class="credits-section">
                        <div class="credits-section__header">Банк · Кредиты</div>
                        <div class="credits-section__body">
                            <h2 class="credits-section__title">Сведения о поручителе</h2>

                            <div class="credits-guarantors" id="guarantors-list">
                                @foreach(old('guarantors', $guarantors) as $index => $guarantor)
                                    <div class="credits-guarantor-item" data-index="{{ $index }}">
                                        <div class="credits-guarantor-item__head">
                                            <label class="credits-label" for="guarantor-{{ $index }}">
                                                Поручитель {{ $index + 1 }}
                                            </label>
                                            @if($index > 0)
                                                <button type="button" class="credits-guarantor-remove" title="Удалить поручителя">×</button>
                                            @endif
                                        </div>
                                        <input class="credits-input" type="text" id="guarantor-{{ $index }}"
                                               name="guarantors[]"
                                               value="{{ $guarantor }}" placeholder="">
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="credits-btn credits-btn--add" id="add-guarantor">
                                + Добавить поручителя
                            </button>
                        </div>
                    </section>
                </div>
            </div>

            <div class="credits-footer">
                <div class="credits-footer__inner">
                    <span class="credits-footer__hint">Сохраните заявку или сбросьте все поля формы</span>
                    <button type="submit" name="reset" value="1" class="credits-btn credits-btn--secondary">
                        Сбросить
                    </button>
                    <button type="submit" name="save" value="1" class="credits-btn credits-btn--save">
                        Сохранить
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var list = document.getElementById('guarantors-list');
    var addBtn = document.getElementById('add-guarantor');
    if (!list || !addBtn) return;

    function renumber() {
        var items = list.querySelectorAll('.credits-guarantor-item');
        items.forEach(function (item, i) {
            item.dataset.index = i;
            var label = item.querySelector('.credits-label');
            var input = item.querySelector('.credits-input');
            if (label) label.textContent = 'Поручитель ' + (i + 1);
            if (input) input.id = 'guarantor-' + i;

            var removeBtn = item.querySelector('.credits-guarantor-remove');
            if (i === 0 && removeBtn) removeBtn.remove();
            if (i > 0 && !removeBtn) {
                var head = item.querySelector('.credits-guarantor-item__head');
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'credits-guarantor-remove';
                btn.title = 'Удалить поручителя';
                btn.textContent = '×';
                head.appendChild(btn);
            }
        });
    }

    function bindRemove(item) {
        var btn = item.querySelector('.credits-guarantor-remove');
        if (btn) {
            btn.addEventListener('click', function () {
                item.remove();
                renumber();
            });
        }
    }

    list.querySelectorAll('.credits-guarantor-item').forEach(bindRemove);

    addBtn.addEventListener('click', function () {
        var count = list.querySelectorAll('.credits-guarantor-item').length;
        var item = document.createElement('div');
        item.className = 'credits-guarantor-item';
        item.dataset.index = count;
        item.innerHTML =
            '<div class="credits-guarantor-item__head">' +
                '<label class="credits-label" for="guarantor-' + count + '">Поручитель ' + (count + 1) + '</label>' +
                '<button type="button" class="credits-guarantor-remove" title="Удалить поручителя">×</button>' +
            '</div>' +
            '<input class="credits-input" type="text" id="guarantor-' + count + '" name="guarantors[]" value="" placeholder="">';
        list.appendChild(item);
        bindRemove(item);
    });
})();
</script>
@endsection
