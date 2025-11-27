<!DOCTYPE html>
<html>

<head>
    <title>HTML Table Example</title>
    <style>
        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h1>Simple HTML Table</h1>
    <a href="{{ route('registerform') }}">RegisterForm</a>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if (!empty($table_arr))


                @foreach($table_arr as $r)

                    <tr>
                        <td>{{ $r->student_name }}</td>
                        <td>{{ $r->email}}</td>
                        <td>{{ $r->created_at }}</td>
                        <td>
                            <a href="{{ route('editing', ['id' => $r->register_id]) }}">
                                Edit</a>
                        </td>
                        <td>
                            <a href="{{ route('deleting', ['id' => $r->register_id])}}">delete</a>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan=" 3">Np Data</td>
                </tr>
            @endif
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Data from various companies</td>
            </tr>
        </tfoot>
    </table>

</body>

</html>