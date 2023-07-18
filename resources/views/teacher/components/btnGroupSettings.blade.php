<div class="btn-group">
    <button type="button" class="btn btn-primary btn-icon rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bx bx-dots-vertical-rounded"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" style="">


            <li>
                <a href="{{ route($resource['route'].'.show',$item->id )}}" class="dropdown-item">
                    Show Details
                </a>
            </li>
            <li>
                <a href="{{ route($resource['route'].'.edit',$item->id )}}" class="dropdown-item">
                    Edit
                </a>
            </li>
            <li>

                <form  action="{{ route($resource['route'].'.destroy', $item->id ) }}" style="" class="deletForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <a href="javascript:;" class="dropdown-item deleteStud">
                        Delete
                    </a>
                </form>
            </li>

    </ul>
</div>
