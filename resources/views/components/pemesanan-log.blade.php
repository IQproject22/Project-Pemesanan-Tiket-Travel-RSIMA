<div>
  <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Mobil</th>
                <th>Tanggal Pemesanan</th>
                <th>Tanggal Pembayaran</th>
                {{-- <th></th>jikadiperlukan status --}}
                {{-- <th>Status</th> --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($logs as $item)
            {{-- <tr style="background-color: {{ strtotime($item->return_date) < strtotime(now()) ? 'green' : 'red' }}; color: white;"> --}}
                <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->user->username }}</td>
                <td>{{ $item->travel->title }}</td>
                <td>{{ $item->created_at }}</td>
                 {{-- <td>
                            @if (strtotime($item->return_date) < strtotime(now()))
                                Berhasil Bayar
                            @else
                                Belum Bayar
                            @endif
                        </td> --}}
                {{-- <td>{{ $item->actual_return_date }}</td> --}}
            </tr>

            @endforeach

        </tbody>

    </table>
</div>
