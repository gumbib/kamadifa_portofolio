<span>
    <br></br>
    <br></br>
    <br></br>
    <br></br>
    <br></br>
</span>


<section class="homeContact">
    <div class="container">
        <div class="homeContact__wrap">
            <div class="row">
                <div class="col-lg-6">
                    <div class="section__title">
                        <span class="sub-title">Terhubung dengan kami</span>
                        <h2 class="title">Punya pertanyaan? Jangan ragu untuk menghubungi kami</h2>
                    </div>
                    <div class="homeContact__content">
                        <!-- <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form</p> -->
                        <h2 class="mail"><a href="mailto:[EMAIL_ADDRESS]">kamadifa.umpwr@gmail.com</a></h2>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="homeContact__form">
                        <form action="{{ route('contact-create') }}" method="POST">
                            @csrf
                            <input type="text" name="sender_name" placeholder="Enter name*" required>
                            <input type="email" name="sender_email" placeholder="Enter mail*" required>
                            <input type="text" name="subject" placeholder="Enter subject*" required>
                            <textarea name="message" placeholder="Enter Message*" required></textarea>
                            <input type="hidden" name="address" value="">
                            <button type="submit">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
