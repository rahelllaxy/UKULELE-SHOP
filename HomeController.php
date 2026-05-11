<?php

class HomeController extends Controller {

    public function index() {
        $ukModel  = $this->model("Ukulele");
        $testiModel = $this->model("Testimonial");

        $data["ukuleles"]      = $ukModel->getUkuleles();
        $data["testimonials"]  = $testiModel->getTestimonials();

        $this->view("home", $data);
    }
}
