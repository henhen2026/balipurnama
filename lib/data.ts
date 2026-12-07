import { q, one } from "./db";

export interface RouteRow {
  id: number; origin: string; destination: string; origin_slug: string; destination_slug: string;
  distance_km: number; duration_minutes: number; description: string; is_active: boolean;
  sort_order: number; min_price?: number; schedule_count?: number;
}

export interface ScheduleRow {
  id: number; route_id: number; class_id: number; fleet_id: number; departure_time: string;
  arrival_time: string | null; origin: string; destination: string; duration_minutes: number;
  distance_km: number; class_name: string; class_slug: string; layout: string; class_image: string;
  facilities: string; capacity: number; fleet_name: string; plate_number: string; price: number;
  remaining?: number; sold_out?: boolean; enough?: boolean; booked_count?: number;
}

export async function getOrigins(): Promise<string[]> {
  return (await q<{ origin: string }>("SELECT DISTINCT origin FROM routes WHERE is_active = true ORDER BY origin")).map((r) => r.origin);
}

export async function getDestinations(): Promise<string[]> {
  return (await q<{ destination: string }>("SELECT DISTINCT destination FROM routes WHERE is_active = true ORDER BY destination")).map((r) => r.destination);
}

export async function getHomeRoutes() {
  return q<RouteRow>(
    `SELECT r.*, (SELECT MIN(t.price) FROM tariffs t WHERE t.route_id = r.id) AS min_price,
            (SELECT COUNT(*)::int FROM schedules s WHERE s.route_id = r.id AND s.is_active = true) AS schedule_count
     FROM routes r WHERE r.is_active = true ORDER BY r.sort_order, r.id`
  );
}

export async function getActiveClasses() {
  return q<any>("SELECT * FROM classes WHERE is_active = true ORDER BY sort_order, id");
}

export async function getPublishedPosts(limit = 3) {
  return q<any>("SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC LIMIT $1", [limit]);
}

export async function getActiveTestimonials(limit = 6) {
  return q<any>("SELECT * FROM testimonials WHERE is_active = true ORDER BY sort_order LIMIT $1", [limit]);
}

export async function getActiveFaqs(limit?: number) {
  if (limit) return q<any>("SELECT * FROM faqs WHERE is_active = true ORDER BY sort_order, id LIMIT $1", [limit]);
  return q<any>("SELECT * FROM faqs WHERE is_active = true ORDER BY sort_order, id");
}

export async function getGallery() {
  return q<any>("SELECT * FROM gallery WHERE is_active = true ORDER BY category, sort_order, id");
}

export async function getRoutesWithTariffs() {
  const routes = await q<RouteRow>(
    `SELECT r.*, (SELECT MIN(t.price) FROM tariffs t WHERE t.route_id = r.id) AS min_price
     FROM routes r WHERE r.is_active = true ORDER BY r.sort_order, r.id`
  );
  const tariffs = await q<any>(
    `SELECT t.*, c.name AS class_name, c.slug AS class_slug, c.layout, c.seat_capacity,
            c.description AS class_description, c.image AS class_image, c.facilities
     FROM tariffs t JOIN classes c ON c.id = t.class_id
     WHERE c.is_active = true ORDER BY t.route_id, c.sort_order`
  );
  const schedules = await q<any>(
    `SELECT s.route_id, s.departure_time FROM schedules s
     WHERE s.is_active = true ORDER BY s.route_id, s.departure_time`
  );
  const tariffsByRoute: Record<number, any[]> = {};
  for (const t of tariffs) (tariffsByRoute[t.route_id] ||= []).push(t);
  const scheduleMap: Record<number, string[]> = {};
  for (const s of schedules) (scheduleMap[s.route_id] ||= []).push(s.departure_time);
  return { routes, tariffsByRoute, scheduleMap };
}

export async function getAllTariffs() {
  return q<any>(
    `SELECT t.*, r.origin, r.destination, r.distance_km, c.name AS class_name, c.facilities, c.slug AS class_slug
     FROM tariffs t JOIN routes r ON r.id = t.route_id JOIN classes c ON c.id = t.class_id
     WHERE r.is_active = true AND c.is_active = true ORDER BY r.sort_order, c.sort_order`
  );
}

export async function getPackageRoutes() {
  return q<any>(
    `SELECT r.*, p.base_price, p.price_per_kg, p.min_weight, p.estimated_days
     FROM routes r JOIN package_rates p ON p.route_id = r.id AND p.is_active = true
     WHERE r.is_active = true ORDER BY r.sort_order, r.id`
  );
}

export async function searchSchedules(origin: string, destination: string, date: string, classId = 0, passengers = 1) {
  const params: any[] = [date, origin, destination];
  let sql = `SELECT s.id, s.route_id, s.class_id, s.fleet_id, s.departure_time, s.arrival_time,
                    r.origin, r.destination, r.duration_minutes, r.distance_km,
                    c.name AS class_name, c.slug AS class_slug, c.layout, c.image AS class_image,
                    c.facilities, c.seat_capacity AS class_capacity,
                    f.name AS fleet_name, f.plate_number, f.capacity, f.status AS fleet_status,
                    COALESCE(s.price_override, (SELECT t.price FROM tariffs t WHERE t.route_id = s.route_id AND t.class_id = s.class_id LIMIT 1), 0) AS price,
                    (SELECT COUNT(*)::int FROM booking_seats bs JOIN bookings b ON b.id = bs.booking_id
                       WHERE bs.schedule_id = s.id AND bs.travel_date = $1::date AND b.status NOT IN ('cancelled','expired')) AS booked_count
             FROM schedules s
             JOIN routes r ON r.id = s.route_id
             JOIN classes c ON c.id = s.class_id
             JOIN fleets f ON f.id = s.fleet_id
             WHERE r.is_active = true AND c.is_active = true AND s.is_active = true
               AND f.status = 'active' AND r.origin = $2 AND r.destination = $3`;
  if (classId > 0) {
    params.push(classId);
    sql += ` AND s.class_id = $${params.length}`;
  }
  sql += " ORDER BY s.departure_time";
  const rows = await q<ScheduleRow>(sql, params);
  return rows.map((row) => {
    const remaining = Math.max(0, Number(row.capacity) - Number(row.booked_count));
    return { ...row, remaining, sold_out: remaining < 1, enough: remaining >= passengers };
  });
}

export async function findSchedule(id: number): Promise<ScheduleRow | null> {
  return one<ScheduleRow>(
    `SELECT s.id, s.route_id, s.class_id, s.fleet_id, s.departure_time, s.arrival_time,
            r.origin, r.destination, r.duration_minutes, r.distance_km,
            c.name AS class_name, c.slug AS class_slug, c.layout, c.image AS class_image,
            c.facilities, c.description AS class_description,
            f.name AS fleet_name, f.plate_number, f.capacity, f.status AS fleet_status,
            COALESCE(s.price_override, (SELECT t.price FROM tariffs t WHERE t.route_id = s.route_id AND t.class_id = s.class_id LIMIT 1), 0) AS price
     FROM schedules s
     JOIN routes r ON r.id = s.route_id
     JOIN classes c ON c.id = s.class_id
     JOIN fleets f ON f.id = s.fleet_id
     WHERE s.id = $1 AND s.is_active = true AND r.is_active = true AND c.is_active = true AND f.status = 'active'`,
    [id]
  );
}

export async function getBookedSeats(scheduleId: number, date: string): Promise<string[]> {
  const rows = await q<{ seat_number: string }>(
    `SELECT bs.seat_number FROM booking_seats bs JOIN bookings b ON b.id = bs.booking_id
     WHERE bs.schedule_id = $1 AND bs.travel_date = $2::date AND b.status NOT IN ('cancelled','expired')
     ORDER BY bs.seat_number`,
    [scheduleId, date]
  );
  return rows.map((r) => r.seat_number);
}

export async function findBookingByCode(code: string) {
  return one<any>(
    `SELECT b.*, s.departure_time, s.arrival_time, r.origin, r.destination, r.duration_minutes,
            c.name AS class_name, f.name AS fleet_name, f.plate_number,
            p.id AS payment_id, p.status AS payment_verify_status, p.proof_file, p.created_at AS payment_created_at
     FROM bookings b
     JOIN schedules s ON s.id = b.schedule_id
     JOIN routes r ON r.id = s.route_id
     JOIN classes c ON c.id = s.class_id
     JOIN fleets f ON f.id = s.fleet_id
     LEFT JOIN payments p ON p.reference_type = 'booking' AND p.reference_id = b.id
     WHERE b.code = $1 ORDER BY p.id DESC LIMIT 1`,
    [code]
  );
}

export async function findShipmentByCode(code: string) {
  return one<any>(
    `SELECT sh.*, r.origin, r.destination, r.distance_km
     FROM shipments sh LEFT JOIN routes r ON r.id = sh.route_id WHERE sh.tracking_code = $1`,
    [code]
  );
}

export async function getShipmentEvents(shipmentId: number) {
  return q<any>("SELECT * FROM shipment_events WHERE shipment_id = $1 ORDER BY occurred_at DESC, id DESC", [shipmentId]);
}

export async function findPaymentReference(code: string) {
  const booking = await one<any>("SELECT * FROM bookings WHERE code = $1", [code]);
  if (booking) {
    return { type: "booking", id: Number(booking.id), code: booking.code, total: Number(booking.total), label: `Reservasi tiket ${booking.code}` };
  }
  const shipment = await one<any>("SELECT * FROM shipments WHERE tracking_code = $1", [code]);
  if (shipment) {
    return { type: "shipment", id: Number(shipment.id), code: shipment.tracking_code, total: Number(shipment.cost), label: `Pengiriman paket ${shipment.tracking_code}` };
  }
  return null;
}

export async function getPublishedPost(slug: string) {
  return one<any>("SELECT * FROM posts WHERE slug = $1 AND status = 'published'", [slug]);
}

export async function getRelatedPosts(id: number) {
  return q<any>("SELECT * FROM posts WHERE status = 'published' AND id <> $1 ORDER BY published_at DESC LIMIT 3", [id]);
}

export async function getBlogPage(page: number, perPage = 9) {
  const total = Number((await one<{ c: number }>("SELECT COUNT(*)::int AS c FROM posts WHERE status = 'published'"))?.c || 0);
  const pages = Math.max(1, Math.ceil(total / perPage));
  const current = Math.max(1, Math.min(pages, page));
  const posts = await q<any>(
    "SELECT * FROM posts WHERE status = 'published' ORDER BY published_at DESC LIMIT $1 OFFSET $2",
    [perPage, (current - 1) * perPage]
  );
  return { posts, page: current, pages, total };
}
