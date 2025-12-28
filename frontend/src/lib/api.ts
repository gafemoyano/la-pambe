/**
 * WordPress & WooCommerce API Client
 * La Pambelé Frontend
 */

import type {
  Toque,
  ToqueRaw,
  Product,
  WCProductRaw,
  Page,
  PageRaw,
  APIError,
  FetchOptions,
} from '@/types';

const WP_API_URL = import.meta.env.PUBLIC_WP_API_URL || 'http://localhost/wp-json';
const SITE_URL = import.meta.env.PUBLIC_SITE_URL || 'http://localhost:4321';

/**
 * Fetch wrapper with error handling
 */
async function fetchAPI<T>(
  endpoint: string,
  options: FetchOptions = {}
): Promise<T> {
  const url = `${WP_API_URL}${endpoint}`;

  try {
    const response = await fetch(url, {
      headers: {
        'Content-Type': 'application/json',
      },
      ...options,
    });

    if (!response.ok) {
      const error: APIError = await response.json();
      throw new Error(error.message || `API Error: ${response.status}`);
    }

    return await response.json();
  } catch (error) {
    console.error(`API Fetch Error (${endpoint}):`, error);
    throw error;
  }
}

/**
 * Transform raw Toque data from WordPress
 */
function transformToque(raw: ToqueRaw): Toque {
  const featuredImage = raw._embedded?.['wp:featuredmedia']?.[0];

  return {
    id: raw.id,
    slug: raw.slug,
    title: raw.title.rendered,
    content: raw.content.rendered,
    excerpt: raw.excerpt.rendered,
    fecha: raw.meta.toque_fecha,
    hora: raw.meta.toque_hora,
    lugar: raw.meta.toque_lugar,
    ciudad: raw.meta.toque_ciudad,
    boletasUrl: raw.meta.toque_boletas_url,
    agotado: raw.meta.toque_agotado,
    precio: raw.meta.toque_precio,
    con: raw.meta.toque_con,
    featuredImage: featuredImage
      ? {
          url: featuredImage.source_url,
          alt: featuredImage.alt_text || '',
          width: featuredImage.media_details?.width,
          height: featuredImage.media_details?.height,
        }
      : undefined,
  };
}

/**
 * Transform WooCommerce product data
 */
function transformProduct(raw: WCProductRaw): Product {
  return {
    id: raw.id,
    name: raw.name,
    slug: raw.slug,
    price: raw.price,
    regularPrice: raw.regular_price,
    salePrice: raw.sale_price || undefined,
    onSale: raw.on_sale,
    description: raw.description,
    shortDescription: raw.short_description,
    images: raw.images.map((img) => ({
      src: img.src,
      alt: img.alt || raw.name,
    })),
    inStock: raw.stock_status === 'instock',
    categories: raw.categories.map((cat) => cat.name),
  };
}

/**
 * Transform WordPress page data
 */
function transformPage(raw: PageRaw): Page {
  const featuredImage = raw._embedded?.['wp:featuredmedia']?.[0];

  return {
    id: raw.id,
    slug: raw.slug,
    title: raw.title.rendered,
    content: raw.content.rendered,
    excerpt: raw.excerpt.rendered,
    featuredImage: featuredImage
      ? {
          url: featuredImage.source_url,
          alt: featuredImage.alt_text || '',
        }
      : undefined,
  };
}

// ============================================================================
// TOQUES (GIGS) API
// ============================================================================

/**
 * Get all toques (optionally filtered)
 */
export async function getToques(options?: {
  proximos?: boolean;
  pasados?: boolean;
  limit?: number;
}): Promise<Toque[]> {
  const params = new URLSearchParams();
  params.append('_embed', 'true');

  if (options?.proximos) {
    params.append('proximos', 'true');
  }

  if (options?.pasados) {
    params.append('pasados', 'true');
  }

  if (options?.limit) {
    params.append('per_page', options.limit.toString());
  }

  const rawToques = await fetchAPI<ToqueRaw[]>(`/wp/v2/toques?${params}`);
  return rawToques.map(transformToque);
}

/**
 * Get upcoming toques (próximos)
 */
export async function getProximosToques(limit?: number): Promise<Toque[]> {
  return getToques({ proximos: true, limit });
}

/**
 * Get past toques (pasados)
 */
export async function getPasadosToques(limit?: number): Promise<Toque[]> {
  return getToques({ pasados: true, limit });
}

/**
 * Get a single toque by slug
 */
export async function getToque(slug: string): Promise<Toque | null> {
  try {
    const rawToques = await fetchAPI<ToqueRaw[]>(
      `/wp/v2/toques?slug=${slug}&_embed=true`
    );

    if (rawToques.length === 0) {
      return null;
    }

    return transformToque(rawToques[0]);
  } catch (error) {
    console.error(`Error fetching toque "${slug}":`, error);
    return null;
  }
}

// ============================================================================
// PRODUCTS (WOOCOMMERCE) API
// ============================================================================

/**
 * Get all products
 */
export async function getProducts(options?: {
  featured?: boolean;
  limit?: number;
}): Promise<Product[]> {
  const params = new URLSearchParams();

  if (options?.featured) {
    params.append('featured', 'true');
  }

  if (options?.limit) {
    params.append('per_page', options.limit.toString());
  }

  const rawProducts = await fetchAPI<WCProductRaw[]>(
    `/wc/v3/products?${params}`
  );
  return rawProducts.map(transformProduct);
}

/**
 * Get featured products (for homepage)
 */
export async function getFeaturedProducts(limit = 4): Promise<Product[]> {
  return getProducts({ featured: true, limit });
}

/**
 * Get a single product by slug
 */
export async function getProduct(slug: string): Promise<Product | null> {
  try {
    const rawProducts = await fetchAPI<WCProductRaw[]>(
      `/wc/v3/products?slug=${slug}`
    );

    if (rawProducts.length === 0) {
      return null;
    }

    return transformProduct(rawProducts[0]);
  } catch (error) {
    console.error(`Error fetching product "${slug}":`, error);
    return null;
  }
}

// ============================================================================
// PAGES API
// ============================================================================

/**
 * Get a WordPress page by slug
 */
export async function getPage(slug: string): Promise<Page | null> {
  try {
    const rawPages = await fetchAPI<PageRaw[]>(
      `/wp/v2/pages?slug=${slug}&_embed=true`
    );

    if (rawPages.length === 0) {
      return null;
    }

    return transformPage(rawPages[0]);
  } catch (error) {
    console.error(`Error fetching page "${slug}":`, error);
    return null;
  }
}

// ============================================================================
// UTILITY FUNCTIONS
// ============================================================================

/**
 * Format date to Spanish locale
 */
export function formatDate(dateString: string, includeTime?: string): string {
  const date = new Date(dateString);

  const options: Intl.DateTimeFormatOptions = {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    timeZone: 'America/Bogota',
  };

  let formatted = date.toLocaleDateString('es-CO', options);

  if (includeTime) {
    formatted += ` - ${includeTime}`;
  }

  return formatted;
}

/**
 * Check if a toque is in the past
 */
export function isPast(fecha: string): boolean {
  const toqueDate = new Date(fecha);
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  return toqueDate < today;
}

/**
 * Check if a toque is upcoming
 */
export function isUpcoming(fecha: string): boolean {
  return !isPast(fecha);
}

/**
 * Format price for display
 */
export function formatPrice(price: string): string {
  // If price already has formatting, return as is
  if (price.includes('$') || price.includes('COP')) {
    return price;
  }

  // Otherwise format as Colombian Peso
  const numPrice = parseFloat(price);
  if (isNaN(numPrice)) {
    return price;
  }

  return new Intl.NumberFormat('es-CO', {
    style: 'currency',
    currency: 'COP',
    minimumFractionDigits: 0,
  }).format(numPrice);
}
