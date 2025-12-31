<form method="POST" action="/demo-form">
    @csrf
    <input type="text" name="prompt" placeholder="Tulis pertanyaan..." style="width:300px;" required>
    <button type="submit">Kirim ke Qwen</button>
</form>