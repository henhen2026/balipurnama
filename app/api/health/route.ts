import { NextResponse } from "next/server";
import { scalar } from "@/lib/db";

export const dynamic = "force-dynamic";

export async function GET() {
  const env = {
    DATABASE_URL: process.env.DATABASE_URL ? "set" : "missing",
    AUTH_SECRET: process.env.AUTH_SECRET ? "set" : "missing",
    BLOB_READ_WRITE_TOKEN: process.env.BLOB_READ_WRITE_TOKEN ? "set" : "missing",
  };

  let database = false;
  let error: string | null = null;
  try {
    await scalar("SELECT 1");
    database = true;
  } catch (e: any) {
    error = String(e?.message || "unknown error");
  }

  return NextResponse.json(
    { ok: database, env, database, error },
    { status: database ? 200 : 503 }
  );
}
