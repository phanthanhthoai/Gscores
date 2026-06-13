<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>G-Scores Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --bg: #101820;
            --panel: #17212b;
            --panel-soft: #20303d;
            --text: #f4f7f8;
            --muted: #9eb0bb;
            --line: #314656;
            --blue: #4f8cff;
            --green: #3fcf8e;
            --amber: #ffbd4a;
            --red: #ff6b6b;
            --grid: #3d5363;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(79, 140, 255, 0.16), transparent 34%),
                linear-gradient(315deg, rgba(63, 207, 142, 0.12), transparent 38%),
                var(--bg);
            color: var(--text);
            font-family: "Rubik", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .shell {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 44px;
        }

        .topbar, .panel-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
        }

        .topbar { margin-bottom: 24px; }

        h1, h2, p { margin: 0; }

        h1 {
            font-size: clamp(30px, 4vw, 46px);
            line-height: 1;
        }

        h2 { font-size: 20px; }

        .muted { color: var(--muted); }

        .metric {
            display: grid;
            gap: 4px;
            min-width: 180px;
            padding: 14px 18px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel);
        }

        .metric strong {
            color: var(--blue);
            font-size: 26px;
            line-height: 1;
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(340px, 0.85fr);
            gap: 24px;
        }

        .panel {
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: rgba(23, 33, 43, 0.94);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.22);
        }

        .band { margin-top: 24px; }

        .panel-head { margin-bottom: 20px; }

        .search {
            display: grid;
            grid-template-columns: minmax(180px, 1fr) auto;
            gap: 12px;
        }

        input, button {
            height: 48px;
            border-radius: 8px;
            font-size: 16px;
        }

        input {
            width: 100%;
            border: 1px solid var(--line);
            padding: 0 16px;
            color: var(--text);
            background: var(--panel-soft);
            outline: none;
        }

        input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(79, 140, 255, 0.22);
        }

        input::placeholder { color: var(--muted); }

        button {
            border: 0;
            padding: 0 24px;
            background: var(--blue);
            color: white;
            font-weight: 700;
            cursor: pointer;
        }

        .error, .empty {
            margin-top: 12px;
            color: var(--red);
            font-size: 14px;
        }

        .empty { color: var(--amber); }

        .score-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 20px;
        }

        .score {
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel-soft);
            text-align: center;
        }

        .score span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .score strong {
            display: block;
            margin-top: 8px;
            font-size: 24px;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 640px;
            border-collapse: separate;
            border-spacing: 0;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            white-space: nowrap;
        }

        th {
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
        }

        td:last-child, th:last-child { text-align: right; }

        .rank {
            display: inline-grid;
            width: 32px;
            height: 32px;
            place-items: center;
            border-radius: 8px;
            background: var(--blue);
            color: white;
            font-weight: 800;
        }

        .chart-box {
            position: relative;
            height: 380px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel-soft);
            padding: 16px;
        }

        canvas {
            display: block;
            width: 100%;
            height: 100%;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 18px;
            font-size: 14px;
            font-weight: 600;
        }

        .dot {
            display: inline-block;
            width: 11px;
            height: 11px;
            margin-right: 8px;
            border-radius: 50%;
            vertical-align: middle;
        }

        @media (max-width: 860px) {
            .topbar, .grid { display: grid; grid-template-columns: 1fr; }
            .topbar { align-items: start; }
            .search { grid-template-columns: 1fr; }
            button { width: 100%; }
            .score-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 560px) {
            .shell { width: min(100% - 24px, 1180px); padding-top: 18px; }
            .panel { padding: 16px; }
            .panel-head { display: grid; gap: 12px; }
            .score-grid { grid-template-columns: 1fr; }
            .chart-box { height: 320px; }
        }
    </style>
</head>
<body>
    <main class="shell">
        <header class="topbar">
            <div>
                <p class="muted">Điểm thi THPT Quốc gia 2024</p>
                <h1>G-Scores tra cứu điểm</h1>
            </div>
            <div class="metric">
                <span class="muted">Tổng số thí sinh</span>
                <strong>{{ number_format($studentCount) }}</strong>
            </div>
        </header>

        <section class="grid">
            <div class="panel">
                <div class="panel-head">
                    <h2>Tra cứu điểm</h2>
                </div>

                <form class="search" action="{{ route('students.index') }}" method="GET">
                    <input
                        type="text"
                        name="sbd"
                        value="{{ old('sbd', request('sbd')) }}"
                        inputmode="numeric"
                        pattern="[0-9]{8}"
                        maxlength="8"
                        placeholder="Nhập số báo danh, ví dụ: 01000001"
                        aria-label="Số báo danh"
                    >
                    <button type="submit">Tra cứu</button>
                </form>

                @error('sbd')
                    <p class="error">{{ $message }}</p>
                @enderror

                @if (request()->filled('sbd') && !$student && !$errors->has('sbd'))
                    <p class="empty">Không tìm thấy kết quả cho số báo danh {{ request('sbd') }}.</p>
                @endif

                @if ($student)
                    <div class="score-grid">
                        <div class="score">
                            <span>SBD</span>
                            <strong style="color: var(--blue)">{{ $student->sbd }}</strong>
                        </div>
                        @foreach ($subjects as $subject)
                            <div class="score">
                                <span>{{ $subject->name() }}</span>
                                <strong>{{ $student->{$subject->column()} ?? '-' }}</strong>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h2>Top 10 Khối A</h2>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Hạng</th>
                                <th>SBD</th>
                                <th>Toán</th>
                                <th>Vật lý</th>
                                <th>Hóa học</th>
                                <th>Tổng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($topGroupAStudents as $item)
                                <tr>
                                    <td><span class="rank">{{ $loop->iteration }}</span></td>
                                    <td>{{ $item->sbd }}</td>
                                    <td>{{ $item->toan ?? '-' }}</td>
                                    <td>{{ $item->vat_li ?? '-' }}</td>
                                    <td>{{ $item->hoa_hoc ?? '-' }}</td>
                                    <td style="color: var(--amber)"><strong>{{ number_format((float) $item->group_a_total, 2) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Chưa có dữ liệu khối A.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="panel band">
            <div class="panel-head">
                <h2>Báo cáo điểm</h2>
                <div class="legend">
                    <span><i class="dot" style="background: var(--blue)"></i>&gt;= 8</span>
                    <span><i class="dot" style="background: var(--green)"></i>6 - 8</span>
                    <span><i class="dot" style="background: var(--amber)"></i>4 - 6</span>
                    <span><i class="dot" style="background: var(--red)"></i>&lt; 4</span>
                </div>
            </div>

            <div class="chart-box">
                <canvas id="scoreChart" aria-label="Biểu đồ phổ điểm"></canvas>
            </div>

            <div class="table-wrap" style="margin-top: 24px">
                <table>
                    <thead>
                        <tr>
                            <th>Môn học</th>
                            <th>&gt;= 8</th>
                            <th>6 - 8</th>
                            <th>4 - 6</th>
                            <th>&lt; 4</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report as $row)
                            <tr>
                                <td>{{ $row['name'] }}</td>
                                <td>{{ number_format($row['levels']['>= 8 points']) }}</td>
                                <td>{{ number_format($row['levels']['6 - 8 points']) }}</td>
                                <td>{{ number_format($row['levels']['4 - 6 points']) }}</td>
                                <td>{{ number_format($row['levels']['< 4 points']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        const chartData = @json($chartData);
        const style = getComputedStyle(document.documentElement);
        const colors = [
            style.getPropertyValue('--blue').trim(),
            style.getPropertyValue('--green').trim(),
            style.getPropertyValue('--amber').trim(),
            style.getPropertyValue('--red').trim(),
        ];
        const gridColor = style.getPropertyValue('--grid').trim();
        const mutedColor = style.getPropertyValue('--muted').trim();
        const textColor = style.getPropertyValue('--text').trim();
        const canvas = document.getElementById('scoreChart');
        const context = canvas.getContext('2d');

        function drawChart() {
            const pixelRatio = window.devicePixelRatio || 1;
            const bounds = canvas.getBoundingClientRect();
            canvas.width = Math.floor(bounds.width * pixelRatio);
            canvas.height = Math.floor(bounds.height * pixelRatio);
            context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
            context.clearRect(0, 0, bounds.width, bounds.height);

            const padding = { top: 24, right: 20, bottom: 68, left: 68 };
            const width = bounds.width - padding.left - padding.right;
            const height = bounds.height - padding.top - padding.bottom;
            const maxDataValue = Math.max(1, ...chartData.datasets.flatMap((dataset) => dataset.data));
            const maxValue = Math.ceil(maxDataValue / 1000) * 1000 || 1;
            const groupWidth = width / chartData.labels.length;
            const barWidth = Math.max(6, Math.min(18, groupWidth / 6));

            context.strokeStyle = gridColor;
            context.fillStyle = mutedColor;
            context.font = '12px Rubik, system-ui, sans-serif';
            context.textAlign = 'right';
            context.textBaseline = 'middle';
            context.lineWidth = 0.5;

            for (let step = 0; step <= 4; step++) {
                const y = padding.top + height - (height * step / 4);
                const value = Math.round(maxValue * step / 4);
                context.beginPath();
                context.moveTo(padding.left, y);
                context.lineTo(bounds.width - padding.right, y);
                context.stroke();
                context.fillText(value.toLocaleString(), padding.left - 12, y);
            }

            chartData.labels.forEach((label, index) => {
                const baseX = padding.left + groupWidth * index + groupWidth / 2;
                const totalBarsWidth = chartData.datasets.length * barWidth + (chartData.datasets.length - 1) * 4;

                chartData.datasets.forEach((dataset, datasetIndex) => {
                    const value = Number(dataset.data[index] || 0);
                    const barHeight = (value / maxValue) * height;
                    const x = baseX - totalBarsWidth / 2 + datasetIndex * (barWidth + 4);
                    const y = padding.top + height - barHeight;

                    context.fillStyle = colors[datasetIndex];
                    context.beginPath();
                    context.roundRect(x, y, barWidth, barHeight, [4, 4, 0, 0]);
                    context.fill();
                });

                context.save();
                context.translate(baseX, padding.top + height + 24);
                context.rotate(-Math.PI / 5);
                context.fillStyle = textColor;
                context.textAlign = 'right';
                context.textBaseline = 'middle';
                context.font = '600 12px Rubik, system-ui, sans-serif';
                context.fillText(label, 0, 0);
                context.restore();
            });
        }

        drawChart();

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(drawChart, 100);
        });
    </script>
</body>
</html>
