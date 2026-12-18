<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оповещение о новой заявке</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .header {
            background: #0284c7;
            color: #ffffff;
            padding: 24px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .content {
            padding: 24px;
        }

        .section-title {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            margin-bottom: 12px;
            font-weight: 700;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 6px;
        }

        .table-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table-info td {
            padding: 8px 0;
            border-bottom: 1px dashed #f3f4f6;
            font-size: 14px;
        }

        .table-info td.label {
            color: #6b7280;
            width: 40%;
            font-weight: 500;
        }

        .table-info td.value {
            color: #111827;
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            background: #e0f2fe;
            color: #0369a1;
        }

        .footer {
            background: #f9fafb;
            padding: 16px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
            border-t: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Создана новая заявка на сайте Мегабайт Плюс</h2>
    </div>

    <div class="content">
        <div class="section-title">Контактная информация</div>
        <table class="table-info">
            <tr>
                <td class="label">Организация:</td>
                <td class="value">{{ $lead->company }}</td>
            </tr>
            @if($lead->company_inn)
                <tr>
                    <td class="label">ИНН:</td>
                    <td class="value">{{ $lead->company_inn }}</td>
                </tr>
            @endif
            <tr>
                <td class="label">Контактное лицо:</td>
                <td class="value">{{ $lead->name }}</td>
            </tr>
            <tr>
                <td class="label">Телефон:</td>
                <td class="value"><a href="tel:{{ $lead->phone }}"
                                     style="color: #0284c7; text-decoration: none;">{{ $lead->phone }}</a></td>
            </tr>
        </table>

        @if($lead->from_calculator || $lead->tariff_name)
            <div class="section-title">Детали заказа / Тариф</div>
            <table class="table-info">
                @if($lead->app_type)
                    <tr>
                        <td class="label">Модуль:</td>
                        <td class="value">
                        <span class="badge">
                            {{ $lead->app_type === 'bolnitsa' ? 'УМБ (Больница)' : ($lead->app_type === 'apteka' ? 'УМА (Аптека)' : $lead->app_type) }}
                        </span>
                        </td>
                    </tr>
                @endif
                @if($lead->tariff_name)
                    <tr>
                        <td class="label">Выбранный тариф:</td>
                        <td class="value">{{ $lead->tariff_name }}</td>
                    </tr>
                @endif
                @if($lead->tariff_price)
                    <tr>
                        <td class="label">Стоимость:</td>
                        <td class="value" style="color: #059669; font-size: 16px;">{{ $lead->tariff_price }} ₽</td>
                    </tr>
                @endif
                <tr>
                    <td class="label">Тип оплаты:</td>
                    <td class="value">{{ $lead->is_annual ? 'Годовая подписка (со скидкой)' : 'Ежемесячно' }}</td>
                </tr>
                @if($lead->has_platform)
                    <tr>
                        <td class="label">Платформа 1С:</td>
                        <td class="value">Требуется поставка</td>
                    </tr>
                @endif
                @if($lead->licenses_seats)
                    <tr>
                        <td class="label">Кол-во лицензий:</td>
                        <td class="value">{{ $lead->licenses_seats }} шт.</td>
                    </tr>
                @endif
            </table>
        @endif
    </div>

    <div class="footer">
        Заявка автоматически зафиксирована в панели управления service.megabyteplus.
    </div>
</div>
</body>
</html>
