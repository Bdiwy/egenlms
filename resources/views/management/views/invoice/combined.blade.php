
<html>
	<head>
		<meta charset="utf-8">
		<title>Invoice</title>
		<link rel="stylesheet" href="{{ asset('storage/assets/css/combined_invoice.css') }}" />
		<link rel="license" href="https://www.opensource.org/licenses/mit-license/">
		<script src="script.js"></script>
	</head>
	<body>
		<header>
			<h1> Combined Invoice</h1>
			<address non-contenteditable>
				<p>Email : {{ $data['UserInfo']->email }}</p>
				{{-- <p>101 E. Chapman Ave<br>Orange, CA 92866</p> --}}
				<p> Mobile : {{ $data['UserInfo']->phone }}</p>
			</address>
			<span><img alt="" src="http://www.jonathantneal.com/examples/invoice/logo.png"><input type="file" accept="image/*"></span>
		</header>
		<article>
			<h1>Recipient</h1>
			<address non-contenteditable>
				<p> <span> Combined Invoice For :  </span> {{ $data['UserInfo']->first_name }} {{  $data['UserInfo']->last_name }} </p>
			</address>
			<table class="meta">
				{{-- <tr>
					<th><span non-contenteditable>Invoice #</span></th>
					<td><span non-contenteditable>101138</span></td>
				</tr> --}}
				<tr>
					<th><span non-contenteditable>Date</span></th>
					<td><span non-contenteditable>{{ $data['Date'] }}</span></td>
				</tr>
				<tr>
					<th><span non-contenteditable>Amount Due</span></th>
					<td> <span>{{ $data['TotalAmount'] }}  </span>  <span id="prefix" non-contenteditable>{{ $data['Currency'] }}</span></td>
				</tr>
			</table>
			<table class="inventory">
				<thead>
					<tr>
						<th><span non-contenteditable>Student </span></th>
						<th><span non-contenteditable>Course </span></th>
						<th><span non-contenteditable>Teacher </span></th>
						<th><span non-contenteditable>Hours</span></th>
						<th><span non-contenteditable>Price</span></th>
					</tr>
				</thead>
				<tbody>
                    @foreach ($data['MemberCourses'] as $MemberCourse)
                        
                    
					<tr>
						<td><a class="cut">-</a><span non-contenteditable>{{ $MemberCourse->family_member->name }}</span></td>
						<td><span non-contenteditable>{{ $MemberCourse->course->name }}</span></td>
						<td><span non-contenteditable>{{ $MemberCourse->teacher->first_name }}</span></td>
						<td><span non-contenteditable>{{ $MemberCourse->total_hours }}</span></td>
						<td><span>{{ $MemberCourse->price }} </span> <span data-prefix> {{ $data['Currency'] }}</span> </td>
					</tr>

                    @endforeach
				</tbody>
			</table>
			<a class="add">+</a>
			<table class="balance">
				<tr>
					<th><span non-contenteditable>Total</span></th>
					<td><span>{{ $data['TotalAmount'] }} </span> <span data-prefix> {{ $data['Currency'] }}</span> </td>
				</tr>
				{{-- <tr>
					<th><span non-contenteditable>Amount Paid</span></th>
					<td><span data-prefix>$</span><span non-contenteditable>0.00</span></td>
				</tr> --}}
				{{-- <tr>
					<th><span non-contenteditable>Balance Due</span></th>
					<td><span data-prefix>$</span><span>600.00</span></td>
				</tr> --}}
			</table>
		</article>
		{{-- <aside>
			<h1><span non-contenteditable>Additional Notes</span></h1>
			<div non-contenteditable>
				<p>A finance charge of 1.5% will be made on unpaid balances after 30 days.</p>
			</div>
		</aside> --}}
	</body>
</html>
