@extends('layouts.admin')
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    @if(session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif
                    <h5 class="card-title mb-4 d-inline">Episodes</h5>
                    <a  href="{{route('admin.create.episode')}}" class="btn btn-primary mb-4 text-center float-right">Create Episodes</a>

                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">video</th>
                            <th scope="col">thumbnail</th>
                            <th scope="col">name</th>

                            <th scope="col">delete</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $i = 1; @endphp
                        @foreach($episodes as $episode)
                            <tr>
                                <th scope="row">{{$i++}}</th>
                                <td>
                                    <video height="50" width="50" id="player">
                                        <source src="{{asset('/storage/'.$episode->video)}}" type="video/mp4" />
                                        <!-- Captions are optional -->
                                        <track kind="captions" label="English captions" src="#" srclang="en" default />
                                    </video>
                                </td>
                                <td><img width="50" height="50" src="{{asset('/storage/'.$episode->thumbnail)}}" alt=""></td>
                                <td>{{$episode->episode_name}}</td>

                                <td><a href="{{route('admin.delete.episode', $episode->id)}}" class="btn btn-danger  text-center ">delete</a></td>
                            </tr>

                        @endforeach



                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
