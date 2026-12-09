<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} - Technical Data Sheet (TDS) | SD International</title>
    <link href="https://fonts.googleapis.com/css2?family=Calibri:wght@400;700&family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', 'Calibri', Arial, sans-serif;
            background: #f1f5f9;
            color: #111827;
            margin: 0;
            padding: 24px 16px;
            line-height: 1.5;
        }
        .tds-toolbar {
            max-width: 860px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .btn-tool {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-print {
            background: linear-gradient(180deg, #951634 0%, #73001B 100%);
            color: #ffffff;
        }
        .btn-print:hover {
            background: linear-gradient(180deg, #73001B 0%, #580014 100%);
        }
        .btn-back {
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
        }
        .tds-sheet {
            max-width: 860px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .tds-brand-strip {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            background: linear-gradient(90deg, #73001B 0%, #951634 100%);
            border-bottom: 3px solid #D2AC67;
            color: #ffffff;
            gap: 16px;
        }
        .tds-brand-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .tds-brand-left img {
            height: 40px;
            width: auto;
            display: block;
            background: #ffffff;
            padding: 4px 10px;
            border-radius: 4px;
        }
        .tds-brand-meta {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.92);
            text-align: right;
            line-height: 1.4;
        }
        .tds-brand-meta strong {
            color: #ffffff;
            font-size: 14px;
            display: block;
            font-family: 'Montserrat', sans-serif;
        }
        .tds-table-wrap {
            padding: 20px 24px 22px;
        }
        table.tds-excel-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 13.5px;
            border: 1px solid #cbd5e1;
        }
        table.tds-excel-table tr.tds-excel-banner th {
            background: linear-gradient(90deg, #73001B 0%, #951634 100%);
            color: #ffffff;
            font-family: 'Montserrat', 'Poppins', Arial, sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 12px 14px;
            border: 1px solid #73001B;
            border-bottom: 2px solid #D2AC67;
        }
        table.tds-excel-table th.tds-label-cell,
        table.tds-excel-table td.tds-value-cell {
            border: 1px solid #cbd5e1;
            padding: 9px 14px;
            text-align: left;
            vertical-align: middle;
        }
        table.tds-excel-table th.tds-label-cell {
            width: 30%;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 600;
        }
        table.tds-excel-table td.tds-value-cell {
            width: 70%;
            background: #ffffff;
            color: #111827;
            font-weight: 400;
            word-wrap: break-word;
        }
        table.tds-excel-table tr.tds-row-highlight th.tds-label-cell {
            background: #fdf2f4;
            color: #73001B;
            font-weight: 700;
            border-top: 1.5px solid #D2AC67;
            border-bottom: 1.5px solid #D2AC67;
        }
        table.tds-excel-table tr.tds-row-highlight td.tds-value-cell {
            background: #fffbeb;
            color: #57534e;
            font-weight: 600;
            border-top: 1.5px solid #D2AC67;
            border-bottom: 1.5px solid #D2AC67;
        }
        .tds-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 14px 24px;
            font-size: 12px;
            color: #475569;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        @media (max-width: 640px) {
            body { padding: 12px 8px; }
            .tds-brand-strip { flex-direction: column; align-items: flex-start; }
            .tds-brand-meta { text-align: left; }
            .tds-table-wrap { padding: 12px; }
            table.tds-excel-table th.tds-label-cell { width: 38%; }
            table.tds-excel-table td.tds-value-cell { width: 62%; }
        }
        @media print {
            body { background: #ffffff; padding: 0; }
            .tds-toolbar { display: none !important; }
            .tds-sheet { box-shadow: none; border: none; max-width: 100%; }
            .tds-brand-strip,
            table.tds-excel-table tr.tds-excel-banner th,
            table.tds-excel-table th.tds-label-cell,
            table.tds-excel-table tr.tds-row-highlight th.tds-label-cell,
            table.tds-excel-table tr.tds-row-highlight td.tds-value-cell {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="tds-toolbar">
        <a href="{{ slash_url('/' . $product->slug) }}" class="btn-tool btn-back">&larr; Back to Product</a>
        <button type="button" class="btn-tool btn-print" onclick="window.print()">Download / Print PDF</button>
    </div>

    <div class="tds-sheet">
        <div class="tds-brand-strip">
            <div class="tds-brand-left">
                <img src="{{ asset('uploads/2020/07/logo.png') }}" alt="SD International">
            </div>
            <div class="tds-brand-meta">
                <strong>SD International</strong>
                ISO 9001:2015 Certified | Government of India Recognised Two Star Export House
            </div>
        </div>

        <div class="tds-table-wrap">
            <table class="tds-excel-table">
                <tbody>
                    <tr class="tds-excel-banner">
                        <th colspan="2">{{ $tds['header_title'] }}</th>
                    </tr>
                    @foreach($tds['rows'] as $row)
                    <tr class="{{ !empty($row['highlight']) ? 'tds-row-highlight' : '' }}">
                        <th class="tds-label-cell">{{ $row['label'] }}</th>
                        <td class="tds-value-cell">{{ $row['value'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="tds-footer">
            <div><strong>SD International</strong> &mdash; 701, Ashok Heights, Gundavali Hill, Andheri East, Mumbai - 400069, Maharashtra, India</div>
            <div><strong>Phone:</strong> +91 99206 69561 &nbsp;|&nbsp; <strong>Email:</strong> info@sdinternational.com</div>
        </div>
    </div>
</body>
</html>
