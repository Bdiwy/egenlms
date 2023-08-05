<!DOCTYPE html>
<html>
<head>
<style>
table, th, td {
  border: 1px solid black;
}
</style>
</head>
<body>
    @php
        $rows = [
    [
        'savings' => 50,
        'month' => 'February',
        'savings_for_holiday' => 100,
    ],
    [
        'savings' => 50,
        'month' => 'February',
        'savings_for_holiday' => 80,
    ],
    // Add more rows as needed
];
   
    @endphp

<h1>The td rowspan attribute</h1>

<table>
  <tr>
    <th>Month</th>
    <th>Savings</th>
    <th>Savings for holiday!</th>
  </tr>
  
  @php
    $previousMonth = null;
  @endphp

  @foreach ($rows as $row)
    @if ($row['month'] !== $previousMonth)
      <tr>
        <td rowspan="{{ count(array_filter($rows, function ($r) use ($row) {
          return $r['month'] === $row['month'];
        })) }}">
          ${{ $row['savings'] }}
        </td>
        <td>{{ $row['month'] }}</td>
        <td>${{ $row['savings_for_holiday'] }}</td>
      </tr>
      @php
        $previousMonth = $row['month'];
      @endphp
    @else
      <tr>
        <td>{{ $row['month'] }}</td>
        <td>${{ $row['savings_for_holiday'] }}</td>
      </tr>
    @endif
  @endforeach
</table>

</body>
</html>



