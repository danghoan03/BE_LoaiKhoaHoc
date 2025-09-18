public function demo() {
    $data = "Hello, Laravel!";
    return view('demo', compact('data'));
}
