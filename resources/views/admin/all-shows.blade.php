@extends('layouts.admin')
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="container">
                        @if(session()->has('success'))
                            <div class="alert alert-success">
                                {{ session()->get('success') }}
                            </div>
                        @endif
                    </div>
                    <h5 class="card-title mb-4 d-inline">Shows</h5>
                    <a  href="{{route('admin.create.show')}}" class="btn btn-primary mb-4 text-center float-right">Create Shows</a>

                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">title</th>
                            <th scope="col">image</th>
                            <th scope="col">type</th>
                            <th scope="col">date_aired</th>
                            <th scope="col">status</th>
                            <th scope="col">genre</th>
{{--                            <th scope="col">num_available</th>--}}
{{--                            <th scope="col">num_total</th>--}}
                            <th scope="col">created_at</th>
                            <th scope="col">delete</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $i = 1; @endphp
                        @foreach($allShows as $show)
                            <tr>
                                <th scope="row">{{$i++}}</th>
                                <td>{{$show->name}}</td>
                                <td><img src="{{asset('assets/img/'.$show->image)}}" width="60" height="60" alt=""></td>
                                <td>{{$show->type}}</td>
                                <td>{{$show->date_aired}}</td>
                                <td>{{$show->status}}</td>
                                <td>{{$show->genre}}</td>
{{--                                <td>11</td>--}}
{{--                                <td>15</td>--}}
                                <td>{{$show->created_at}}</td>
                                <form action="{{route('admin.delete.show',$show->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <td><button type="submit" class="btn btn-danger  text-center ">delete</button></td>
                                </form>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
