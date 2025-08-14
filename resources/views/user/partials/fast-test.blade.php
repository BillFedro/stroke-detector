<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5><i class="fas fa-clock"></i> Test FAST - Deteksi Dini Stroke</h5>
                <p class="mb-0">Test cepat untuk mendeteksi gejala stroke. Jika ada gejala abnormal, segera hubungi layanan darurat!</p>
            </div>
            <div class="card-body">
                <form action="{{ route('user.fast-test.submit') }}" method="POST">
                    @csrf
                    <div class="row">
                        <!-- Face Test -->
                        <div class="col-md-4">
                            <div class="card border-primary h-100">
                                <div class="card-header bg-primary text-white text-center">
                                    <h5><i class="fas fa-smile"></i> F - FACE (Wajah)</h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48Y2lyY2xlIGN4PSI1MCIgY3k9IjUwIiByPSI0MCIgZmlsbD0iI2ZmZGQzMyIgc3Ryb2tlPSIjZmZiYjMzIiBzdHJva2Utd2lkdGg9IjIiLz48Y2lyY2xlIGN4PSI0MCIgY3k9IjQwIiByPSI1IiBmaWxsPSIjMzMzIi8+PGNpcmNsZSBjeD0iNjAiIGN5PSI0MCIgcj0iNSIgZmlsbD0iIzMzMyIvPjxwYXRoIGQ9Ik0zNSA2NVE1MCA3NSA2NSA2NSIgc3Ryb2tlPSIjMzMzIiBzdHJva2Utd2lkdGg9IjMiIGZpbGw9Im5vbmUiLz48L3N2Zz4=" class="mb-3">
                                    <p><strong>Tes Senyuman:</strong><br>Minta pasien tersenyum. Apakah senyuman terlihat tidak simetris atau mencong?</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="face_test" value="normal" id="face_normal" required>
                                        <label class="form-check-label text-success" for="face_normal">
                                            <i class="fas fa-check"></i> Normal (Simetris)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="face_test" value="abnormal" id="face_abnormal" required>
                                        <label class="form-check-label text-danger" for="face_abnormal">
                                            <i class="fas fa-exclamation-triangle"></i> Abnormal (Mencong)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Arms Test -->
                        <div class="col-md-4">
                            <div class="card border-success h-100">
                                <div class="card-header bg-success text-white text-center">
                                    <h5><i class="fas fa-hand-paper"></i> A - ARMS (Lengan)</h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB4PSIyMCIgeT0iMzAiIHdpZHRoPSI2MCIgaGVpZ2h0PSI0MCIgZmlsbD0iI2ZmZGQzMyIgc3Ryb2tlPSIjZmZiYjMzIiBzdHJva2Utd2lkdGg9IjIiLz48cmVjdCB4PSIxMCIgeT0iMjAiIHdpZHRoPSIyMCIgaGVpZ2h0PSI2MCIgZmlsbD0iI2ZmZGQzMyIgc3Ryb2tlPSIjZmZiYjMzIiBzdHJva2Utd2lkdGg9IjIiLz48cmVjdCB4PSI3MCIgeT0iMjAiIHdpZHRoPSIyMCIgaGVpZ2h0PSI2MCIgZmlsbD0iI2ZmZGQzMyIgc3Ryb2tlPSIjZmZiYjMzIiBzdHJva2Utd2lkdGg9IjIiLz48L3N2Zz4=" class="mb-3">
                                    <p><strong>Tes Kekuatan Lengan:</strong><br>Minta pasien mengangkat kedua lengan selama 10 detik. Apakah salah satu lengan turun?</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="arms_test" value="normal" id="arms_normal" required>
                                        <label class="form-check-label text-success" for="arms_normal">
                                            <i class="fas fa-check"></i> Normal (Seimbang)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="arms_test" value="abnormal" id="arms_abnormal" required>
                                        <label class="form-check-label text-danger" for="arms_abnormal">
                                            <i class="fas fa-exclamation-triangle"></i> Abnormal (Lemah/Turun)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Speech Test -->
                        <div class="col-md-4">
                            <div class="card border-info h-100">
                                <div class="card-header bg-info text-white text-center">
                                    <h5><i class="fas fa-comment"></i> S - SPEECH (Bicara)</h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNMjAgNDBRMjAgMjAgNDAgMjBINjBRODAgMjAgODAgNDBWNjBRODAgODAgNjAgODBINDBMMjAgODBWNDBaIiBmaWxsPSIjZmZkZDMzIiBzdHJva2U9IiNmZmJiMzMiIHN0cm9rZS13aWR0aD0iMiIvPjx0ZXh0IHg9IjUwIiB5PSI1NSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE0IiBmaWxsPSIjMzMzIj5BQkM8L3RleHQ+PC9zdmc+" class="mb-3">
                                    <p><strong>Tes Bicara:</strong><br>Minta pasien mengulang kalimat sederhana. Apakah bicara terdengar pelo atau tidak jelas?</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="speech_test" value="normal" id="speech_normal" required>
                                        <label class="form-check-label text-success" for="speech_normal">
                                            <i class="fas fa-check"></i> Normal (Jelas)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="speech_test" value="abnormal" id="speech_abnormal" required>
                                        <label class="form-check-label text-danger" for="speech_abnormal">
                                            <i class="fas fa-exclamation-triangle"></i> Abnormal (Pelo/Tidak Jelas)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes" class="form-label">Catatan Tambahan (Opsional)</label>
                                <textarea class="form-control" name="notes" id="notes" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-clock"></i> T - TIME (Waktu)</h6>
                                <p class="mb-0"><strong>INGAT:</strong> Jika ada 1 atau lebih gejala abnormal, <strong>SEGERA</strong> hubungi layanan darurat (119) atau bawa ke rumah sakit terdekat!</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="fas fa-check"></i> Submit Test FAST
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
