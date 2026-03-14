<?php include('./layouts/header.php'); ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="text-center mb-4">Descubra seu signo</h2>

            <form id="signo-form" method="POST" action="show_zodiac_sign.php">

                <div class="mb-3">
                    <label class="form-label">Data de nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Descobrir
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>