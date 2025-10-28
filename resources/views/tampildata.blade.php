<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>crud laravel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
  <h1 class="text-center mb-4">edit Data Pegawai</h1>

  <div class="container">

    <div class="row justify-content-center">
        <div class="col-8">
        <div class="car">
            <div class="card-body">
                <form action="/updatedata/{{ $data->id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label">nama</label>
                      <input type="text" name="nama"class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $data->nama }}">
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">email</label>
                        <input type="text" name="email"class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{ $data->email }}">
                        </div></div>
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">jenis kelamin</label>
                        <select class="form-select"name="jeniskelamin" aria-label="Default select example">
                            <option selected>{{ $data->jeniskelamin }}</option>
                            <option value="cowo">cowo</option>
                            <option value="cewe">cewe</option>

                          </select>
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">no tlp</label>
                            <input type="number"name="notlp" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"value="{{ $data->notlp }}">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">lembaga</label>
                                <input type="text"name="lembaga" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"value="{{ $data->lembaga }}">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">keperluan</label>
                                    <input type="text"name="keperluan" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"value="{{ $data->keperluan }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">masukan foto baru</label>
                                        <input type="file"name="foto" class="form-control" value="{{ $data->foto }}">
                                        </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </form>
                </div>
            </div>
        </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script>
    function removeCurrentPhoto() {
        const currentPhoto = document.getElementById('current-photo');
        currentPhoto.src = ''; // Remove the current photo
        currentPhoto.alt = 'No Photo'; // Update the alt text

        // If using a hidden input to manage the removal status
        let removePhotoInput = document.getElementById('remove-photo-input');
        if (!removePhotoInput) {
            removePhotoInput = document.createElement('input');
            removePhotoInput.type = 'hidden';
            removePhotoInput.name = 'remove_photo';
            removePhotoInput.id = 'remove-photo-input';
            document.querySelector('form').appendChild(removePhotoInput);
        }
        removePhotoInput.value = '1'; // Indicate that the photo should be removed
    }
</script>
</body>
</html>
