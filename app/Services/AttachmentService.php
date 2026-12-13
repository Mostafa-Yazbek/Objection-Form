<?php
namespace App\Services;
use App\Models\Attachment;
use App\Models\ComplaintForm;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
class AttachmentService
{
    public function __construct(private AuditService $audit)
    {
    }
    public function store(ComplaintForm $form, UploadedFile $file, string $type, int $userId): Attachment
    {
        $disk = config(
            'filesystems.private_disk',
            'local'
        );
        $path = $file->store(
            'complaints/' . $form->getKey(),
            $disk
        );
        $attachment = Attachment::create([
            'complaint_form_id' => $form->id,
            'type' => $type,
            'disk' => $disk,
            'path' => $path,
            'original_name' => substr($file->getClientOriginalName(), 0, 255),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'sha256' => hash_file('sha256', $file->getRealPath()),
            'uploaded_by' => $userId
        ]);
        $this->audit->record(
            'attachment_uploaded',
            $attachment,
            null,
            ['type' => $type, 'size' => $attachment->size, 'sha256' => $attachment->sha256]
        );
        return $attachment;
    }
    public function delete(Attachment $attachment): void
    {
        Storage::disk(
            $attachment->disk
        )->delete($attachment->path);
        $this->audit->record(
            'attachment_deleted',
            $attachment
        );
        $attachment->delete();
    }
}
