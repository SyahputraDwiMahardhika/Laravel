@extends('layout.app')
@section('content')
    <div class="row">
        <div class="col md-12">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title">{{ $title ?? '' }}</h5>
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row md-3">
                            <div class="col-md-6">

                                {{-- Name --}}
                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter full name"
                                        required value="{{ old('name') }}">
                                </div>

                                {{-- Email --}}
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email"
                                        placeholder="Enter email address" required value="{{ old('email') }}">
                                </div>

                                {{-- Phone --}}
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone"
                                        placeholder="Enter phone number" value="{{ old('phone') }}">
                                </div>

                            </div>

                            <div class="col-md-6">

                                {{-- Gender --}}
                                <div class="mb-3">
                                    <label class="form-label">Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="">-- Select Gender --</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female
                                        </option>
                                    </select>
                                </div>

                                {{-- Address --}}
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address" placeholder="Enter address">{{ old('address') }}</textarea>
                                </div>

                                {{-- Image --}}
                                <div class="mb-3">
                                    <label class="form-label">Image</label>
                                    <input type="file" id="image-input" class="form-control" name="image"><br>
                                    <img id="img-preview" src="{{ asset('assets/img/boy.png') }}" alt="" width="100">
                                </div>

                            </div>
                        </div>



                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
