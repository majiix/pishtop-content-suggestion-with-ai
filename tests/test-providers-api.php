<?php
/**
 * Standalone unit tests for PishTop\AI\Providers and PishTop\AI\API adapters.
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

// Minimal WordPress function stubs for standalone CLI execution.
if ( ! function_exists( 'wp_parse_url' ) ) {
	function wp_parse_url( $url ) {
		return parse_url( $url );
	}
}
if ( ! function_exists( 'esc_url_raw' ) ) {
	function esc_url_raw( $url ) {
		return filter_var( $url, FILTER_SANITIZE_URL ) ?: '';
	}
}
if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( $url ) {
		return $url;
	}
}
if ( ! function_exists( 'untrailingslashit' ) ) {
	function untrailingslashit( $value ) {
		return rtrim( $value, '/\\' );
	}
}
if ( ! function_exists( 'home_url' ) ) {
	function home_url() {
		return 'https://example.com';
	}
}
if ( ! function_exists( 'wp_json_encode' ) ) {
	function wp_json_encode( $data ) {
		return json_encode( $data );
	}
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $str ) {
		return trim( strip_tags( (string) $str ) );
	}
}
if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) {
		return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) );
	}
}
if ( ! function_exists( 'get_option' ) ) {
	function get_option( $name, $default = false ) {
		return $GLOBALS['pishtop_test_options'][ $name ] ?? $default;
	}
}

require_once __DIR__ . '/../includes/class-pishtop-providers.php';
require_once __DIR__ . '/../includes/class-pishtop-api.php';

use PishTop\AI\Providers;
use PishTop\AI\API;

$failures = 0;

function assert_true( bool $cond, string $label ): void {
	global $failures;
	if ( ! $cond ) {
		fwrite( STDERR, "FAIL: {$label}\n" );
		$failures++;
	} else {
		echo "PASS: {$label}\n";
	}
}

// 1. Registry completeness (26 providers).
$all = Providers::get_all();
assert_true( count( $all ) === 26, 'Registry contains all 26 AI providers' );

// 2. Capability filtering.
$emb_providers  = Providers::get_by_capability( 'embedding' );
$rank_providers = Providers::get_by_capability( 'ranking' );
assert_true( isset( $emb_providers['voyageai'], $emb_providers['jina'], $emb_providers['twelvelabs'] ), 'Embedding-only providers appear in embedding list' );
assert_true( ! isset( $rank_providers['voyageai'], $rank_providers['jina'], $rank_providers['twelvelabs'] ), 'Embedding-only providers excluded from ranking list' );
assert_true( isset( $rank_providers['groq'], $rank_providers['xai'] ), 'Ranking-only providers appear in ranking list' );
assert_true( ! isset( $emb_providers['groq'], $emb_providers['xai'] ), 'Ranking-only providers excluded from embedding list' );

// 3. Custom Base URL validation (typical, edge, failure).
assert_true( Providers::validate_custom_base_url( 'https://my-proxy.example.com/v1/' ) === 'https://my-proxy.example.com/v1', 'Valid HTTPS custom base URL accepted and untrailingslashed' );
assert_true( Providers::validate_custom_base_url( 'http://localhost:11434/v1' ) === 'http://localhost:11434/v1', 'Localhost HTTP Ollama URL accepted' );
assert_true( Providers::validate_custom_base_url( 'http://127.0.0.1:11434/v1' ) === 'http://127.0.0.1:11434/v1', '127.0.0.1 HTTP Ollama URL accepted' );
assert_true( Providers::validate_custom_base_url( 'http://192.168.1.50/v1' ) === '', 'Non-localhost HTTP URL rejected' );
assert_true( Providers::validate_custom_base_url( 'ftp://example.com/v1' ) === '', 'Non-HTTP(S) scheme rejected' );

// 4. Legacy OpenRouter key fallback.
$GLOBALS['pishtop_test_options'] = [
	'pishtop_ai_settings' => [
		'api_key'       => 'sk-or-legacy',
		'provider_keys' => [ 'openai' => 'sk-openai-123' ],
	],
];
assert_true( API::get_provider_key( 'openrouter' ) === 'sk-or-legacy', 'Legacy api_key falls back for openrouter' );
assert_true( API::get_provider_key( 'openai' ) === 'sk-openai-123', 'Per-provider key retrieved for openai' );

// 5. Request builders & response parsers across protocols.
$gemini_req = API::build_embedding_request( Providers::get( 'gemini' ), 'https://generativelanguage.googleapis.com/v1beta', 'gkey', 'text-embedding-004', 'hello world' );
assert_true( strpos( $gemini_req['url'], '/models/text-embedding-004:embedContent' ) !== false, 'Gemini embedding URL formatted' );
assert_true( ( $gemini_req['args']['headers']['x-goog-api-key'] ?? '' ) === 'gkey', 'Gemini uses x-goog-api-key header' );
assert_true( API::parse_embedding_response( 'gemini', [ 'embedding' => [ 'values' => [ 0.1, 0.2 ] ] ] ) === [ 0.1, 0.2 ], 'Gemini embedding response parsed' );

$cohere_req = API::build_embedding_request( Providers::get( 'cohere' ), 'https://api.cohere.com/v2', 'ckey', 'embed-v4.0', 'hello' );
assert_true( $cohere_req['url'] === 'https://api.cohere.com/v2/embed', 'Cohere v2 embed URL formatted' );
assert_true( API::parse_embedding_response( 'cohere', [ 'embeddings' => [ 'float' => [ [ 0.5, 0.6 ] ] ] ] ) === [ 0.5, 0.6 ], 'Cohere v2 embedding response parsed' );

$tl_req = API::build_embedding_request( Providers::get( 'twelvelabs' ), 'https://api.twelvelabs.io/v1.3', 'tlkey', 'Marengo-retrieval-2.7', 'hello' );
assert_true( ( $tl_req['args']['headers']['x-api-key'] ?? '' ) === 'tlkey', 'TwelveLabs uses x-api-key header' );
assert_true( API::parse_embedding_response( 'twelvelabs', [ 'text_embedding' => [ 'segments' => [ [ 'float' => [ 0.9, 0.8 ] ] ] ] ] ) === [ 0.9, 0.8 ], 'TwelveLabs embedding response parsed' );

$gemini_chat = API::parse_chat_response( 'gemini', [ 'candidates' => [ [ 'content' => [ 'parts' => [ [ 'text' => '[10,20]' ] ] ] ] ] ] );
assert_true( $gemini_chat === '[10,20]', 'Gemini chat response parsed' );

$cohere_chat = API::parse_chat_response( 'cohere', [ 'message' => [ 'content' => [ [ 'text' => '[5,6]' ] ] ] ] );
assert_true( $cohere_chat === '[5,6]', 'Cohere v2 chat response parsed' );

$ranked = API::parse_ranked_ids( "```json\n[20, 999, 10]\n```", [ [ 'id' => 10 ], [ 'id' => 20 ] ] );
assert_true( $ranked === [ 20, 10 ], 'Ranked IDs parsed and filtered to valid candidates only' );

if ( $failures > 0 ) {
	exit( 1 );
}
echo "All provider & API tests passed.\n";
