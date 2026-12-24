@extends('user.layout.master');

@section('content')
    <section class="container py-5">

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="p-4 card pizza-card">

                    <h4>📍 Address</h4>
                    <p>Downtown Street 123</p>

                    <hr>

                    <h4>📞 Phone</h4>
                    <p>+1 555 123 4567</p>

                    <hr>

                    <h4>📧 Email</h4>
                    <p>info@pizzaparadise.com</p>

                </div>

            </div>

            <div class="col-lg-8">

                <div class="p-4 card pizza-card">

                    <h3>Send Message</h3>

                    <form action="{{ route('user#contact') }}" method="post">

                        <input class="mb-3 form-control" name="name" placeholder="Full Name"
                            value="{{ Auth::user()->name }}">

                        <input class="mb-3 form-control" name="email" placeholder="Email"
                            value="{{ old('email') }}">

                        <input class="mb-3 form-control" name="phone" placeholder="Phone"
                            value="{{ old('phone') }}">

                        <textarea class="mb-3 form-control" name="message" rows="5" placeholder="Message" ></textarea>

                        <button class="btn order-btn">
                            Send Message
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </section>
@endsection

@if (Session::has('success'))
    @section('script')
        <script>
            Swal.fire({
                title: "Sweet!",
                text: "Thank You for sending a Message",
                imageUrl: "https://media1.tenor.com/m/6BSt2hvH45kAAAAd/dog-dance-brazil-dance.gif",
                imageWidth: 400,
                imageHeight: 200,
                imageAlt: "Custom image"
            });
        </script>
    @endsection
@endif
