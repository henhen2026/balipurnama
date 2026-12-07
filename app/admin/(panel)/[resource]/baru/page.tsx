import { notFound } from "next/navigation";
import Flash from "@/components/Flash";
import ResourceForm from "@/components/admin/ResourceForm";
import { requireAdmin } from "@/lib/auth";
import { RESOURCES, isResource } from "@/lib/resources";
import { getOptionMaps } from "@/lib/admin-data";

export const dynamic = "force-dynamic";

export default async function ResourceCreatePage({
  params,
  searchParams,
}: {
  params: Promise<{ resource: string }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const { resource } = await params;
  if (!isResource(resource)) notFound();
  const config = RESOURCES[resource];
  const session = await requireAdmin();
  if (config.superadminOnly && session.role !== "superadmin") notFound();

  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "");
  const maps = await getOptionMaps();

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />
      <ResourceForm resource={resource} config={config} record={null} maps={maps} />
    </>
  );
}
