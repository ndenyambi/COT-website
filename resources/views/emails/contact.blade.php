<style>
    .container {
        width: 90%;
        margin: auto;
        overflow: hidden;
    }

    h2 {
        color: #1B325C;
        text-transform: capitalize;
    }

    tbody tr:first-child {
        text-transform: capitalize;
    }

    th {
        text-transform: uppercase;
        color: #1B325C;
        text-align: left;
    }

    th,
    td {
        border: 1px solid #333;
        padding: 10px;
    }

    .text-capitalize {
        text-transform: capitalize;
    }
</style>

<div class="container">
    <h2>message from the COT website</h2>
    <table>
        <thead>
            <tr>
                <th>Attribute</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data->only(['name', 'email', 'phone']) as $key => $value)
                <tr>
                    <td>{{ $key }}</td>
                    <td class="{{ $key == 'name' ? 'text-capitalize' : '' }}">
                        {{ $value }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>{{ $data->message }}</p>
</div>
