import { q } from "./db";

export interface Option {
  value: string;
  label: string;
}

export interface OptionMaps {
  routes: Option[];
  classes: Option[];
  fleets: Option[];
}

export async function getOptionMaps(): Promise<OptionMaps> {
  const [routes, classes, fleets] = await Promise.all([
    q<any>("SELECT id, origin, destination FROM routes ORDER BY sort_order, id"),
    q<any>("SELECT id, name FROM classes ORDER BY sort_order, id"),
    q<any>("SELECT id, name, plate_number FROM fleets ORDER BY id"),
  ]);
  return {
    routes: routes.map((r) => ({ value: String(r.id), label: `${r.origin} → ${r.destination}` })),
    classes: classes.map((c) => ({ value: String(c.id), label: String(c.name) })),
    fleets: fleets.map((f) => ({ value: String(f.id), label: `${f.name} (${f.plate_number})` })),
  };
}

export function hydrateRows(resource: string, rows: any[], maps: OptionMaps): any[] {
  const map = (list: Option[]) => {
    const lookup: Record<string, string> = {};
    for (const item of list) lookup[item.value] = item.label;
    return lookup;
  };
  if (resource === "armada") {
    const classes = map(maps.classes);
    return rows.map((row) => ({ ...row, class_label: classes[String(row.class_id)] || "-" }));
  }
  if (resource === "jadwal") {
    const routes = map(maps.routes);
    const classes = map(maps.classes);
    const fleets = map(maps.fleets);
    return rows.map((row) => ({
      ...row,
      route_label: routes[String(row.route_id)] || "-",
      class_label: classes[String(row.class_id)] || "-",
      fleet_label: fleets[String(row.fleet_id)] || "-",
    }));
  }
  if (resource === "tarif" || resource === "tarif-paket") {
    const routes = map(maps.routes);
    const classes = map(maps.classes);
    return rows.map((row) => ({
      ...row,
      route_label: routes[String(row.route_id)] || "-",
      class_label: classes[String(row.class_id)] || "-",
    }));
  }
  return rows;
}
