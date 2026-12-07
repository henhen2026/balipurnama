import { neon, type NeonQueryFunction } from "@neondatabase/serverless";

let client: NeonQueryFunction<false, false> | null = null;

function connection(): NeonQueryFunction<false, false> {
  if (!process.env.DATABASE_URL) {
    throw new Error("DATABASE_URL is not set. Copy .env.example to .env.local.");
  }
  if (!client) {
    client = neon(process.env.DATABASE_URL);
  }
  return client;
}

/** Run a parameterized SQL query ($1, $2, ...) and return rows. */
export async function q<T = any>(text: string, params: any[] = []): Promise<T[]> {
  return (await connection().query(text, params)) as unknown as T[];
}

export async function one<T = any>(text: string, params: any[] = []): Promise<T | null> {
  const rows = await q<T>(text, params);
  return rows[0] ?? null;
}

export async function scalar<T = any>(text: string, params: any[] = []): Promise<T | null> {
  const row = await one<Record<string, T>>(text, params);
  if (!row) return null;
  return Object.values(row)[0] ?? null;
}

/** Insert a row and return the generated id. */
export async function insert(table: string, data: Record<string, any>): Promise<number> {
  const keys = Object.keys(data);
  const cols = keys.map((k) => `"${k}"`).join(", ");
  const placeholders = keys.map((_, i) => `$${i + 1}`).join(", ");
  const row = await one<{ id: number }>(
    `INSERT INTO "${table}" (${cols}) VALUES (${placeholders}) RETURNING id`,
    keys.map((k) => data[k])
  );
  return Number(row?.id);
}

/** Update a row by id. */
export async function update(table: string, id: number, data: Record<string, any>): Promise<void> {
  const keys = Object.keys(data);
  if (!keys.length) return;
  const sets = keys.map((k, i) => `"${k}" = $${i + 1}`).join(", ");
  await q(`UPDATE "${table}" SET ${sets} WHERE id = $${keys.length + 1}`, [
    ...keys.map((k) => data[k]),
    id,
  ]);
}

export async function tableExists(name: string): Promise<boolean> {
  const value = await scalar<string>(
    "SELECT to_regclass($1)::text",
    [`public.${name}`]
  );
  return Boolean(value);
}
