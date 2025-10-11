@extends('layouts.master')
@section('title')
    @lang('translation.Read_Email')
@endsection
@section('css')
    <link href="{{ URL::asset('assets/libs/datatables.net-bs4/datatables.net-bs4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ URL::asset('assets/libs/datatables.net-buttons-bs4/datatables.net-buttons-bs4.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/datatables.net-responsive-bs4/datatables.net-responsive-bs4.min.css') }}"
        rel="stylesheet" type="text/css" />
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Messages
        @endslot
        @slot('title')
            Messages
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <table id="datatable"
                        class="table table-bordered dt-responsive nowrap w-100 dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Sender</th>
                                <th>Recevier</th>
                                <th>Message</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($conversations as $row)
                                <tr>
                                    <td>{{ $row->userOne->name }}</td>
                                    <td>{{ $row->userTwo->name }}</td>
                                    <td>
                                        @if ($row->messages[0]->message)
                                            <p>{{ Str::limit($row->messages[0]->message, 10) }}</p>
                                        @elseif ($row->messages[0]->image_path)
                                            <img src="{{ asset('storage/' . $row->image_path) }}" alt="Image"
                                                width="100">
                                        @elseif ($row->messages[0]->video_path)
                                            <video width="200" controls>
                                                <source src="{{ asset('storage/' . $row->video_path) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        @elseif ($row->messages[0]->voice_note_path)
                                            <audio controls>
                                                <source src="{{ asset('storage/' . $row->voice_note_path) }}"
                                                    type="audio/mpeg">
                                                Your browser does not support the audio element.
                                            </audio>
                                        @else
                                            <p>No content</p>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-primary btn-sm"
                                            href="{{ route('admin.messages.detail', ['id' => $row->id]) }}">
                                            <i data-feather="eye" class="icon-lg"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
@endsection
@section('script')
    <script src="{{ URL::asset('assets/libs/datatables.net/datatables.net.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/datatables.net-bs4/datatables.net-bs4.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/datatables.net-buttons/datatables.net-buttons.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/datatables.net-buttons-bs4/datatables.net-buttons-bs4.min.js') }}"></script>

    <script src="{{ URL::asset('assets/libs/datatables.net-responsive/datatables.net-responsive.min.js') }}"></script>
    <script src="{{ URL::asset('assets/libs/datatables.net-responsive-bs4/datatables.net-responsive-bs4.min.js') }}">
    </script>
    <script src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>
    <script src="{{ URL::asset('assets/js/app.min.js') }}"></script>
@endsection
