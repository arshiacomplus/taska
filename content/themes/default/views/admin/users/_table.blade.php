@forelse ($pagination->data as $user)
    <tr>
        <td data-label="@trans('id')">{{ $user->id }}</td>
        <td data-label="@trans('username')">{{ $user->username }}</td>
        <td data-label="@trans('email')">{{ $user->email }}</td>
        <td data-label="@trans('role')">
            @if ($user->role == 'admin')
                <span class="badge bg-success">@trans('admin')</span>
            @else
                <span class="badge bg-secondary">@trans('user')</span>
            @endif
        </td>
        <td data-label="@trans('created_at')">{{  show_date($user->created_at) }}</td>
        <td data-label="@trans('actions')" class="text-center">
            <a href="/admin/users/edit/{{ $user->id }}" class="btn btn-info btn-sm" title="@trans('edit')"><i class='bx bx-edit'></i></a>
            <form action="/admin/users/delete/{{ $user->id }}" method="POST" class="d-inline delete-form">
                <button type="submit" class="btn btn-danger btn-sm" title="@trans('delete')"><i class='bx bx-trash'></i></button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center">@trans('no_user_found')</td>
    </tr>
@endforelse