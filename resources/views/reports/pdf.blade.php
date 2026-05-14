<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERMS Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #212529;
            margin: 20px;
        }

        h1,
        h2,
        h3 {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .section {
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <h1>ERMS Report</h1>
    <p>DAB Enterprise Ltd.</p>
    <p>Generated: {{ now()->format('F d, Y H:i:s') }}</p>

    @forelse($jobPositions as $position)
    <div class="section">
        <h2>{{ $position->position_name }}</h2>
        <p><strong>Department:</strong> {{ $position->department }}</p>
        <p><strong>Qualification:</strong> {{ $position->required_qualification }}</p>
        <p><strong>Description:</strong> {{ $position->description }}</p>

        @if($position->marks->isEmpty())
        <p>No applicants have applied for this position yet.</p>
        @else
        <h3>Applicants and Scores</h3>
        <table>
            <thead>
                <tr>
                    <th>Applicant Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                @foreach($position->marks->sortByDesc('score') as $mark)
                <tr>
                    <td>{{ $mark->applicant->applicant_names }}</td>
                    <td>{{ $mark->applicant->contact_number }}</td>
                    <td>{{ $mark->applicant->email }}</td>
                    <td>{{ $mark->score }}/100</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($position->topApplicant)
        <p><strong>Highest scoring applicant:</strong> {{ $position->topApplicant->applicant->applicant_names }} ({{ $position->topApplicant->score }}/100)</p>
        @endif
        @endif
    </div>
    @empty
    <p>No job positions available.</p>
    @endforelse
</body>

</html>