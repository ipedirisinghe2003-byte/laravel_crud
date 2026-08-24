@extends('layouts.main')
@section('pageContent')

<div class="page-Content">
    <div class="container">

        <div class="row">
            <div class="col-md-12 p-4" align="center">
                <h2>Student Management</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-md-2"></div>

            <div class="col-md-8">
                <div class="stu-form-area">

                    <form action="{{ route('student.save') }}" method="POST">
                        @csrf

                        <div class="row">

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        Student Name
                                    </label>

                                    <input name="stu_name"
                                           type="text"
                                           class="@error('stu_name') is-invalid @enderror form-control"
                                           id="email">

                                    @error('stu_name')
                                        <div class="text-danger form-text">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dob" class="form-label">
                                        Student DOB
                                    </label>

                                    <input name="stu_dob"
                                           type="date"
                                           class="@error('stu_dob') is-invalid @enderror form-control"
                                           id="dob">

                                    @error('stu_dob')
                                        <div class="text-danger form-text">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">
                                        Address
                                    </label>

                                    <input name="stu_address"
                                           type="text"
                                           class="@error('stu_address') is-invalid @enderror form-control"
                                           id="exampleInputEmail1">

                                    @error('stu_address')
                                        <div class="text-danger form-text">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Register Now
                        </button>

                    </form>

                </div>
            </div>

            <div class="col-md-2"></div>
        </div>

        <div class="row">
            <div class="dataTableArea mt-5">

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">DOB</th>
                            <th scope="col">Address</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($students as $key => $student)


                        <tr>
                            <th scope="row">{{ ++$key }}</th>
                            <td>{{ $student->stu_name }}</td>
                            <td>{{ $student->stu_dob }}</td>
                            <td>{{ $student->stu_address }}</td>
                            <td><a href="{{ route('student.edit', $student->id) }}"><i  style="color:green;"  class="bi bi-pencil"></i></a>
                                |
                                <a href="{{ route('student.delete', $student->id) }}" onclick="return confirm('Are you sure you want to delete this student?')"><i style="color:red;" class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                          @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>

@endsection
