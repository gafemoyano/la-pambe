/**
 * La Pambelé - TypeScript Type Definitions
 */

// WordPress API Response Types
export interface WPRendered {
  rendered: string;
}

export interface WPImage {
  id: number;
  source_url: string;
  alt_text: string;
  media_details?: {
    width: number;
    height: number;
    sizes?: {
      [key: string]: {
        source_url: string;
        width: number;
        height: number;
      };
    };
  };
}

// Toque (Gig/Concert) Types
export interface ToqueMeta {
  toque_fecha: string;        // YYYY-MM-DD
  toque_hora?: string;        // HH:MM
  toque_lugar: string;        // Venue name
  toque_ciudad: string;       // City
  toque_boletas_url?: string; // Ticket URL
  toque_agotado: boolean;     // Sold out
  toque_precio?: string;      // Price (free text)
  toque_con?: string;         // Guest artists
}

export interface ToqueRaw {
  id: number;
  date: string;
  modified: string;
  slug: string;
  status: string;
  type: string;
  title: WPRendered;
  content: WPRendered;
  excerpt: WPRendered;
  featured_media: number;
  meta: ToqueMeta;
  _embedded?: {
    'wp:featuredmedia'?: WPImage[];
  };
}

export interface Toque {
  id: number;
  slug: string;
  title: string;
  content: string;
  excerpt: string;
  fecha: string;              // YYYY-MM-DD
  hora?: string;              // HH:MM
  lugar: string;
  ciudad: string;
  boletasUrl?: string;
  agotado: boolean;
  precio?: string;
  con?: string;               // Guest artists
  featuredImage?: {
    url: string;
    alt: string;
    width?: number;
    height?: number;
  };
}

// WooCommerce Product Types
export interface WCImage {
  id: number;
  src: string;
  name: string;
  alt: string;
}

export interface WCProductRaw {
  id: number;
  name: string;
  slug: string;
  permalink: string;
  price: string;
  regular_price: string;
  sale_price: string;
  on_sale: boolean;
  description: string;
  short_description: string;
  images: WCImage[];
  categories: Array<{
    id: number;
    name: string;
    slug: string;
  }>;
  stock_status: 'instock' | 'outofstock' | 'onbackorder';
  variations?: number[];
}

export interface Product {
  id: number;
  name: string;
  slug: string;
  price: string;
  regularPrice: string;
  salePrice?: string;
  onSale: boolean;
  description: string;
  shortDescription: string;
  images: Array<{
    src: string;
    alt: string;
  }>;
  inStock: boolean;
  categories: string[];
}

// WordPress Page Type
export interface PageRaw {
  id: number;
  slug: string;
  title: WPRendered;
  content: WPRendered;
  excerpt: WPRendered;
  featured_media: number;
  _embedded?: {
    'wp:featuredmedia'?: WPImage[];
  };
}

export interface Page {
  id: number;
  slug: string;
  title: string;
  content: string;
  excerpt: string;
  featuredImage?: {
    url: string;
    alt: string;
  };
}

// Utility Types
export interface APIError {
  code: string;
  message: string;
  data?: {
    status: number;
  };
}

export interface FetchOptions {
  cache?: RequestCache;
  revalidate?: number;
}
