@extends('layouts.main')
@section('pageContent')




        <div class="row">
            <div class="col-md-12 p-4" align="center">
                <h2>Student Management</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-md-2"></div>

            <div class="col-md-8">
                <div class="stu-form-area">

                    <form action="{{ route('student.update',$student->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        Student Name
                                    </label>

                                     <input name="stu_name"
                                         value="{{ $student->stu_name }}"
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
                                         value="{{ $student->stu_dob }}"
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
                                         value="{{ $student->stu_address }}"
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
                            update
                        </button>

                    </form>

                </div>
            </div>

            <div class="col-md-2">

            </div>
        </div>


    @endsection



