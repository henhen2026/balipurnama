import { put } from "@vercel/blob";

const MAX_BYTES = 5 * 1024 * 1024;
const ALLOWED = ["image/jpeg", "image/png", "image/webp", "application/pdf"];

export interface UploadResult {
  ok: boolean;
  path?: string;
  error?: string;
}

/**
 * Save an uploaded proof file.
 * - On Vercel (BLOB_READ_WRITE_TOKEN present) files go to Vercel Blob.
 * - Otherwise a data URL is returned and stored in the database, so the app
 *   still works locally / on any Node host without extra storage.
 */
export async function saveUpload(file: File | null | undefined, folder = "proofs"): Promise<UploadResult> {
  if (!file || !file.size) {
    return { ok: false, error: "Bukti pembayaran wajib diunggah." };
  }
  if (file.size > MAX_BYTES) {
    return { ok: false, error: "Ukuran file maksimal 5 MB." };
  }
  if (!ALLOWED.includes(file.type)) {
    return { ok: false, error: "Format file harus JPG, PNG, WEBP, atau PDF." };
  }

  const ext = file.name.split(".").pop()?.toLowerCase().replace(/[^a-z0-9]/g, "") || "bin";
  const key = `${folder}/${Date.now()}-${Math.random().toString(16).slice(2, 10)}.${ext}`;

  if (process.env.BLOB_READ_WRITE_TOKEN) {
    try {
      const blob = await put(key, file, { access: "public", addRandomSuffix: false });
      return { ok: true, path: blob.url };
    } catch (error: any) {
      return { ok: false, error: "Gagal mengunggah file: " + (error?.message || "unknown error") };
    }
  }

  const buffer = Buffer.from(await file.arrayBuffer());
  return { ok: true, path: `data:${file.type};base64,${buffer.toString("base64")}` };
}
