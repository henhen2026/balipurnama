import { notFound } from "next/navigation";
import Flash from "@/components/Flash";
import ResourceForm from "@/components/admin/ResourceForm";
import { requireAdmin } from "@/lib/auth";
import { one } from "@/lib/db";
import { RESOURCES, isResource } from "@/lib/resources";
import { getOptionMaps } from "@/lib/admin-data";

export const dynamic = "force-dynamic";

export default async function ResourceEditPage({
  params,
  searchParams,
}: {
  params: Promise<{ resource: string; id: string }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const { resource, id } = await params;
  if (!isResource(resource)) notFound();
  const config = RESOURCES[resource];
  const session = await requireAdmin();
  if (config.superadminOnly && session.role !== "superadmin") notFound();

  const record = await one<any>(`SELECT * FROM "${config.table}" WHERE id = $1`, [Number(id)]);
  if (!record) notFound();

  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "");
  const maps = await getOptionMaps();

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />
      <ResourceForm resource={resource} config={config} record={record} maps={maps} />
    </>
  );
}
