<?php

namespace Tests\Concerns;

use Illuminate\Http\UploadedFile;

trait CreatesFakeImages
{
    /**
     * PNG 1x1 valid agar pengujian unggah gambar tidak bergantung pada ekstensi GD.
     */
    protected function fakePngUpload(string $name = 'gambar.png'): UploadedFile
    {
        $bytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $bytes);
    }
}
