-- 1. Catalogo con categoria, vendedor e imagen principal de Google Drive.
SELECT
    products.id,
    products.name,
    products.slug,
    products.price,
    products.stock,
    categories.name AS category,
    seller_profiles.store_name AS seller,
    primary_image.drive_file_id,
    primary_image.url AS image_url
FROM products
INNER JOIN categories ON categories.id = products.category_id
INNER JOIN seller_profiles ON seller_profiles.user_id = products.seller_id
LEFT JOIN LATERAL (
    SELECT product_images.drive_file_id, product_images.url
    FROM product_images
    WHERE product_images.product_id = products.id
    ORDER BY product_images.is_primary DESC, product_images.position
    LIMIT 1
) AS primary_image ON true
WHERE products.status = 'published'
  AND products.deleted_at IS NULL
ORDER BY products.is_featured DESC, products.created_at DESC;

-- 2. Busqueda y filtrado simultaneo por nombre, categoria, precio y existencia.
SELECT
    products.name,
    categories.name AS category,
    products.price,
    products.stock
FROM products
INNER JOIN categories ON categories.id = products.category_id
WHERE products.status = 'published'
  AND products.deleted_at IS NULL
  AND products.name ILIKE '%laptop%'
  AND categories.slug = 'computacion'
  AND products.price BETWEEN 10000 AND 20000
  AND products.stock > 0
ORDER BY products.price;

-- 3. Contenido del carrito y calculo de subtotales y total.
SELECT
    users.email AS buyer,
    products.name AS product,
    cart_items.quantity,
    products.price AS unit_price,
    cart_items.quantity * products.price AS subtotal,
    SUM(cart_items.quantity * products.price) OVER () AS cart_total
FROM carts
INNER JOIN users ON users.id = carts.user_id
INNER JOIN cart_items ON cart_items.cart_id = carts.id
INNER JOIN products ON products.id = cart_items.product_id
WHERE users.email = 'comprador@bazar.test';

-- 4. Pedido con productos, cantidades y datos historicos de precio.
SELECT
    orders.order_number,
    users.name AS buyer,
    orders.status,
    orders.currency,
    order_items.product_name,
    order_items.quantity,
    order_items.unit_price,
    order_items.subtotal,
    orders.total,
    orders.placed_at
FROM orders
INNER JOIN users ON users.id = orders.buyer_id
INNER JOIN order_items ON order_items.order_id = orders.id
WHERE orders.order_number = 'EBR-20260812-0001'
ORDER BY order_items.id;

-- 5. Direccion congelada del pedido para conservar el historial de entrega.
SELECT
    orders.order_number,
    order_addresses.recipient_name,
    order_addresses.street,
    order_addresses.exterior_number,
    order_addresses.neighborhood,
    order_addresses.postal_code,
    order_addresses.municipality,
    order_addresses.state,
    order_addresses.country
FROM order_addresses
INNER JOIN orders ON orders.id = order_addresses.order_id
WHERE orders.order_number = 'EBR-20260812-0001';

-- 6. Historial auditable de cambios de estado del pedido.
SELECT
    orders.order_number,
    order_status_histories.previous_status,
    order_status_histories.new_status,
    users.name AS changed_by,
    order_status_histories.note,
    order_status_histories.created_at
FROM order_status_histories
INNER JOIN orders ON orders.id = order_status_histories.order_id
LEFT JOIN users ON users.id = order_status_histories.changed_by
ORDER BY order_status_histories.created_at;

-- 7. Resumen administrativo de pedidos por estado.
SELECT
    status,
    COUNT(*) AS orders_count,
    SUM(total) AS sales_total_mxn
FROM orders
GROUP BY status
ORDER BY orders_count DESC;

-- 8. Relaciones y restricciones registradas por PostgreSQL.
SELECT
    table_name,
    constraint_name,
    constraint_type
FROM information_schema.table_constraints
WHERE table_schema = 'public'
  AND table_name IN (
      'users',
      'products',
      'cart_items',
      'orders',
      'order_items'
  )
ORDER BY table_name, constraint_type, constraint_name;
