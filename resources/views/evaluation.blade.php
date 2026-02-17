<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Evaluation System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 550px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 26px;
            color: #667eea;
            margin-bottom: 5px;
        }

        .header p {
            color: #888;
            font-size: 14px;
        }

        .student-name {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: #333;
            background: #f0f2ff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .grades-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 25px;
        }

        .grade-box {
            flex: 1;
            background: #f8f9ff;
            border: 2px solid #e8ecff;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }

        .grade-box .label {
            font-size: 11px;
            color: #888;
            font-weight: 600;
            text-transform: uppercase;
        }

        .grade-box .value {
            font-size: 22px;
            font-weight: 700;
            color: #667eea;
            margin-top: 4px;
        }

        .divider {
            height: 1px;
            background: #eee;
            margin: 20px 0;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .result-label {
            font-size: 15px;
            color: #555;
            font-weight: 600;
        }

        .result-value {
            font-size: 20px;
            font-weight: 700;
        }

        .average-value { color: #667eea; font-size: 24px; }
        .grade-a { color: #28a745; }
        .grade-b { color: #17a2b8; }
        .grade-c { color: #e67e22; }
        .grade-d { color: #e74c3c; }
        .grade-f { color: #c0392b; }
        .passed  { color: #28a745; }
        .failed  { color: #dc3545; }

        .award-banner {
            margin-top: 20px;
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            font-size: 18px;
            font-weight: 700;
        }

        .award-highest { background: linear-gradient(135deg, #f7971e, #ffd200); color: #333; }
        .award-high    { background: linear-gradient(135deg, #c0c0c0, #e8e8e8); color: #333; }
        .award-honors  { background: linear-gradient(135deg, #cd7f32, #e8a87c); color: white; }
        .award-none    { background: #f0f0f0; color: #999; font-size: 15px; }
    </style>
</head>
<body>
    <div class="card">

        <div class="header">
            <h1> Student Evaluation</h1>
            <p>Academic Performance Report</p>
        </div>

        <div class="student-name">
             {{ $name }}
        </div>

        <div class="grades-row">
            <div class="grade-box">
                <div class="label">Prelim</div>
                <div class="value">{{ $prelim }}</div>
            </div>
            <div class="grade-box">
                <div class="label">Midterm</div>
                <div class="value">{{ $midterm }}</div>
            </div>
            <div class="grade-box">
                <div class="label">Final</div>
                <div class="value">{{ $final }}</div>
            </div>
        </div>

        <div class="divider"></div>

    
        <div class="result-item">
            <span class="result-label">Average</span>
            <span class="result-value average-value">{{ number_format($average, 2) }}</span>
        </div>

        <div class="result-item">
            <span class="result-label">Letter Grade</span>
            @if($letterGrade == 'A')
                <span class="result-value grade-a">{{ $letterGrade }}</span>
            @elseif($letterGrade == 'B')
                <span class="result-value grade-b">{{ $letterGrade }}</span>
            @elseif($letterGrade == 'C')
                <span class="result-value grade-c">{{ $letterGrade }}</span>
            @elseif($letterGrade == 'D')
                <span class="result-value grade-d">{{ $letterGrade }}</span>
            @else
                <span class="result-value grade-f">{{ $letterGrade }}</span>
            @endif
        </div>

       
        <div class="result-item">
            <span class="result-label"> Remarks</span>
            @if($remarks == 'Passed')
                <span class="result-value passed">✅ {{ $remarks }}</span>
            @else
                <span class="result-value failed">❌ {{ $remarks }}</span>
            @endif
        </div>

        @if($award == 'With Highest Honors')
            <div class="award-banner award-highest">{{ $award }}</div>
        @elseif($award == 'With High Honors')
            <div class="award-banner award-high">{{ $award }}</div>
        @elseif($award == 'With Honors')
            <div class="award-banner award-honors">{{ $award }}</div>
        @else
            <div class="award-banner award-none">{{ $award }}</div>
        @endif

    </div>
</body>
</html>
