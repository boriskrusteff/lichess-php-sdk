<?php
/**
 * ApiAccountPlaying200ResponseNowPlayingInner
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * Lichess.org API reference
 *
 * # Introduction Welcome to the reference for the Lichess API! Lichess is free/libre, open-source chess server powered by volunteers and donations. - Get help in the [Lichess Discord channel](https://discord.gg/lichess) - API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/) - API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui) - [Contribute to this documentation on Github](https://github.com/lichess-org/api) - Check out [Lichess widgets to embed in your website](https://lichess.org/developers) - [Download all Lichess rated games](https://database.lichess.org/) - [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles) - [Download all evaluated positions](https://database.lichess.org/#evals)  ## Endpoint All requests go to `https://lichess.org` (unless otherwise specified).  ## Clients - [Python general API](https://github.com/lichess-org/berserk) - [MicroPython general API](https://github.com/mkomon/uberserk) - [Python general API - async](https://pypi.org/project/async-lichess-sdk) - [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot) - [Python Board API for Certabo](https://github.com/haklein/certabo-lichess) - [Java general API](https://github.com/tors42/chariot) - [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine) - [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET) - [.NET general API](https://github.com/Dblike/LichessSharp)  ## Rate limiting All requests are rate limited using various strategies, to ensure the API remains responsive for everyone. Only make one request at a time. If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429), please wait a full minute before resuming API usage.  ## Streaming with ND-JSON Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.  Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.  ## Authentication ### Which authentication method is right for me? [Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)  ### Personal Access Token Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow. - [Generate a personal access token](https://lichess.org/account/oauth/token) - `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"` - [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)  ### Token Security - Keep your tokens secret. Do not share them in public repositories or public forums. - Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account. - Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users. - If you suspect a token has been compromised, revoke it immediately.  To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).  ### Authorization Code Flow with PKCE The authorization code flow with PKCE allows your users to **login with Lichess**. Lichess supports unregistered and public clients (no client authentication, choose any unique client id). The only accepted code challenge method is `S256`. Access tokens are long-lived (expect one year), unless they are revoked. Refresh tokens are not supported.  See the [documentation for the OAuth endpoints](#tag/OAuth) or the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.  - [Demo app](https://lichess-org.github.io/api-demo/) - [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app) - [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask) - [Java example](https://github.com/tors42/lichess-oauth-pkce-app) - [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)  #### Real life examples - [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants)) - [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour)) - [English Chess Federation](https://ecf.octoknight.com/) - [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)  ### Token format Access tokens and authorization codes match `^[A-Za-z0-9_]+$`. The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters. By convention tokens have a recognizable prefix, but do not rely on this.
 *
 * The version of the OpenAPI document: 2.0.110
 * Contact: contact@lichess.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.18.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Lichess\Model;

use \ArrayAccess;
use \Lichess\ObjectSerializer;

/**
 * ApiAccountPlaying200ResponseNowPlayingInner Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class ApiAccountPlaying200ResponseNowPlayingInner implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'apiAccountPlaying_200_response_nowPlaying_inner';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'full_id' => 'string',
        'game_id' => 'string',
        'fen' => 'string',
        'color' => '\Lichess\Model\GameColor',
        'last_move' => 'string',
        'source' => '\Lichess\Model\GameSource',
        'status' => '\Lichess\Model\GameStatusName',
        'variant' => '\Lichess\Model\Variant',
        'speed' => '\Lichess\Model\Speed',
        'perf' => '\Lichess\Model\PerfType',
        'rated' => 'bool',
        'has_moved' => 'bool',
        'opponent' => '\Lichess\Model\ApiAccountPlaying200ResponseNowPlayingInnerOpponent',
        'is_my_turn' => 'bool',
        'seconds_left' => 'int',
        'tournament_id' => 'string',
        'swiss_id' => 'string',
        'winner' => '\Lichess\Model\GameColor',
        'rating_diff' => 'int'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'full_id' => null,
        'game_id' => null,
        'fen' => null,
        'color' => null,
        'last_move' => null,
        'source' => null,
        'status' => null,
        'variant' => null,
        'speed' => null,
        'perf' => null,
        'rated' => null,
        'has_moved' => null,
        'opponent' => null,
        'is_my_turn' => null,
        'seconds_left' => null,
        'tournament_id' => null,
        'swiss_id' => null,
        'winner' => null,
        'rating_diff' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'full_id' => false,
        'game_id' => false,
        'fen' => false,
        'color' => false,
        'last_move' => false,
        'source' => false,
        'status' => false,
        'variant' => false,
        'speed' => false,
        'perf' => false,
        'rated' => false,
        'has_moved' => false,
        'opponent' => false,
        'is_my_turn' => false,
        'seconds_left' => false,
        'tournament_id' => false,
        'swiss_id' => false,
        'winner' => false,
        'rating_diff' => false
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'full_id' => 'fullId',
        'game_id' => 'gameId',
        'fen' => 'fen',
        'color' => 'color',
        'last_move' => 'lastMove',
        'source' => 'source',
        'status' => 'status',
        'variant' => 'variant',
        'speed' => 'speed',
        'perf' => 'perf',
        'rated' => 'rated',
        'has_moved' => 'hasMoved',
        'opponent' => 'opponent',
        'is_my_turn' => 'isMyTurn',
        'seconds_left' => 'secondsLeft',
        'tournament_id' => 'tournamentId',
        'swiss_id' => 'swissId',
        'winner' => 'winner',
        'rating_diff' => 'ratingDiff'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'full_id' => 'setFullId',
        'game_id' => 'setGameId',
        'fen' => 'setFen',
        'color' => 'setColor',
        'last_move' => 'setLastMove',
        'source' => 'setSource',
        'status' => 'setStatus',
        'variant' => 'setVariant',
        'speed' => 'setSpeed',
        'perf' => 'setPerf',
        'rated' => 'setRated',
        'has_moved' => 'setHasMoved',
        'opponent' => 'setOpponent',
        'is_my_turn' => 'setIsMyTurn',
        'seconds_left' => 'setSecondsLeft',
        'tournament_id' => 'setTournamentId',
        'swiss_id' => 'setSwissId',
        'winner' => 'setWinner',
        'rating_diff' => 'setRatingDiff'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'full_id' => 'getFullId',
        'game_id' => 'getGameId',
        'fen' => 'getFen',
        'color' => 'getColor',
        'last_move' => 'getLastMove',
        'source' => 'getSource',
        'status' => 'getStatus',
        'variant' => 'getVariant',
        'speed' => 'getSpeed',
        'perf' => 'getPerf',
        'rated' => 'getRated',
        'has_moved' => 'getHasMoved',
        'opponent' => 'getOpponent',
        'is_my_turn' => 'getIsMyTurn',
        'seconds_left' => 'getSecondsLeft',
        'tournament_id' => 'getTournamentId',
        'swiss_id' => 'getSwissId',
        'winner' => 'getWinner',
        'rating_diff' => 'getRatingDiff'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('full_id', $data ?? [], null);
        $this->setIfExists('game_id', $data ?? [], null);
        $this->setIfExists('fen', $data ?? [], null);
        $this->setIfExists('color', $data ?? [], null);
        $this->setIfExists('last_move', $data ?? [], null);
        $this->setIfExists('source', $data ?? [], null);
        $this->setIfExists('status', $data ?? [], null);
        $this->setIfExists('variant', $data ?? [], null);
        $this->setIfExists('speed', $data ?? [], null);
        $this->setIfExists('perf', $data ?? [], null);
        $this->setIfExists('rated', $data ?? [], null);
        $this->setIfExists('has_moved', $data ?? [], null);
        $this->setIfExists('opponent', $data ?? [], null);
        $this->setIfExists('is_my_turn', $data ?? [], null);
        $this->setIfExists('seconds_left', $data ?? [], null);
        $this->setIfExists('tournament_id', $data ?? [], null);
        $this->setIfExists('swiss_id', $data ?? [], null);
        $this->setIfExists('winner', $data ?? [], null);
        $this->setIfExists('rating_diff', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['full_id'] === null) {
            $invalidProperties[] = "'full_id' can't be null";
        }
        if ($this->container['game_id'] === null) {
            $invalidProperties[] = "'game_id' can't be null";
        }
        if ($this->container['fen'] === null) {
            $invalidProperties[] = "'fen' can't be null";
        }
        if ($this->container['color'] === null) {
            $invalidProperties[] = "'color' can't be null";
        }
        if ($this->container['last_move'] === null) {
            $invalidProperties[] = "'last_move' can't be null";
        }
        if ($this->container['source'] === null) {
            $invalidProperties[] = "'source' can't be null";
        }
        if ($this->container['variant'] === null) {
            $invalidProperties[] = "'variant' can't be null";
        }
        if ($this->container['speed'] === null) {
            $invalidProperties[] = "'speed' can't be null";
        }
        if ($this->container['perf'] === null) {
            $invalidProperties[] = "'perf' can't be null";
        }
        if ($this->container['rated'] === null) {
            $invalidProperties[] = "'rated' can't be null";
        }
        if ($this->container['has_moved'] === null) {
            $invalidProperties[] = "'has_moved' can't be null";
        }
        if ($this->container['opponent'] === null) {
            $invalidProperties[] = "'opponent' can't be null";
        }
        if ($this->container['is_my_turn'] === null) {
            $invalidProperties[] = "'is_my_turn' can't be null";
        }
        if ($this->container['seconds_left'] === null) {
            $invalidProperties[] = "'seconds_left' can't be null";
        }
        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets full_id
     *
     * @return string
     */
    public function getFullId()
    {
        return $this->container['full_id'];
    }

    /**
     * Sets full_id
     *
     * @param string $full_id full_id
     *
     * @return self
     */
    public function setFullId($full_id)
    {
        if (is_null($full_id)) {
            throw new \InvalidArgumentException('non-nullable full_id cannot be null');
        }
        $this->container['full_id'] = $full_id;

        return $this;
    }

    /**
     * Gets game_id
     *
     * @return string
     */
    public function getGameId()
    {
        return $this->container['game_id'];
    }

    /**
     * Sets game_id
     *
     * @param string $game_id game_id
     *
     * @return self
     */
    public function setGameId($game_id)
    {
        if (is_null($game_id)) {
            throw new \InvalidArgumentException('non-nullable game_id cannot be null');
        }
        $this->container['game_id'] = $game_id;

        return $this;
    }

    /**
     * Gets fen
     *
     * @return string
     */
    public function getFen()
    {
        return $this->container['fen'];
    }

    /**
     * Sets fen
     *
     * @param string $fen fen
     *
     * @return self
     */
    public function setFen($fen)
    {
        if (is_null($fen)) {
            throw new \InvalidArgumentException('non-nullable fen cannot be null');
        }
        $this->container['fen'] = $fen;

        return $this;
    }

    /**
     * Gets color
     *
     * @return \Lichess\Model\GameColor
     */
    public function getColor()
    {
        return $this->container['color'];
    }

    /**
     * Sets color
     *
     * @param \Lichess\Model\GameColor $color color
     *
     * @return self
     */
    public function setColor($color)
    {
        if (is_null($color)) {
            throw new \InvalidArgumentException('non-nullable color cannot be null');
        }
        $this->container['color'] = $color;

        return $this;
    }

    /**
     * Gets last_move
     *
     * @return string
     */
    public function getLastMove()
    {
        return $this->container['last_move'];
    }

    /**
     * Sets last_move
     *
     * @param string $last_move last_move
     *
     * @return self
     */
    public function setLastMove($last_move)
    {
        if (is_null($last_move)) {
            throw new \InvalidArgumentException('non-nullable last_move cannot be null');
        }
        $this->container['last_move'] = $last_move;

        return $this;
    }

    /**
     * Gets source
     *
     * @return \Lichess\Model\GameSource
     */
    public function getSource()
    {
        return $this->container['source'];
    }

    /**
     * Sets source
     *
     * @param \Lichess\Model\GameSource $source source
     *
     * @return self
     */
    public function setSource($source)
    {
        if (is_null($source)) {
            throw new \InvalidArgumentException('non-nullable source cannot be null');
        }
        $this->container['source'] = $source;

        return $this;
    }

    /**
     * Gets status
     *
     * @return \Lichess\Model\GameStatusName|null
     */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
     * Sets status
     *
     * @param \Lichess\Model\GameStatusName|null $status status
     *
     * @return self
     */
    public function setStatus($status)
    {
        if (is_null($status)) {
            throw new \InvalidArgumentException('non-nullable status cannot be null');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * Gets variant
     *
     * @return \Lichess\Model\Variant
     */
    public function getVariant()
    {
        return $this->container['variant'];
    }

    /**
     * Sets variant
     *
     * @param \Lichess\Model\Variant $variant variant
     *
     * @return self
     */
    public function setVariant($variant)
    {
        if (is_null($variant)) {
            throw new \InvalidArgumentException('non-nullable variant cannot be null');
        }
        $this->container['variant'] = $variant;

        return $this;
    }

    /**
     * Gets speed
     *
     * @return \Lichess\Model\Speed
     */
    public function getSpeed()
    {
        return $this->container['speed'];
    }

    /**
     * Sets speed
     *
     * @param \Lichess\Model\Speed $speed speed
     *
     * @return self
     */
    public function setSpeed($speed)
    {
        if (is_null($speed)) {
            throw new \InvalidArgumentException('non-nullable speed cannot be null');
        }
        $this->container['speed'] = $speed;

        return $this;
    }

    /**
     * Gets perf
     *
     * @return \Lichess\Model\PerfType
     */
    public function getPerf()
    {
        return $this->container['perf'];
    }

    /**
     * Sets perf
     *
     * @param \Lichess\Model\PerfType $perf perf
     *
     * @return self
     */
    public function setPerf($perf)
    {
        if (is_null($perf)) {
            throw new \InvalidArgumentException('non-nullable perf cannot be null');
        }
        $this->container['perf'] = $perf;

        return $this;
    }

    /**
     * Gets rated
     *
     * @return bool
     */
    public function getRated()
    {
        return $this->container['rated'];
    }

    /**
     * Sets rated
     *
     * @param bool $rated rated
     *
     * @return self
     */
    public function setRated($rated)
    {
        if (is_null($rated)) {
            throw new \InvalidArgumentException('non-nullable rated cannot be null');
        }
        $this->container['rated'] = $rated;

        return $this;
    }

    /**
     * Gets has_moved
     *
     * @return bool
     */
    public function getHasMoved()
    {
        return $this->container['has_moved'];
    }

    /**
     * Sets has_moved
     *
     * @param bool $has_moved has_moved
     *
     * @return self
     */
    public function setHasMoved($has_moved)
    {
        if (is_null($has_moved)) {
            throw new \InvalidArgumentException('non-nullable has_moved cannot be null');
        }
        $this->container['has_moved'] = $has_moved;

        return $this;
    }

    /**
     * Gets opponent
     *
     * @return \Lichess\Model\ApiAccountPlaying200ResponseNowPlayingInnerOpponent
     */
    public function getOpponent()
    {
        return $this->container['opponent'];
    }

    /**
     * Sets opponent
     *
     * @param \Lichess\Model\ApiAccountPlaying200ResponseNowPlayingInnerOpponent $opponent opponent
     *
     * @return self
     */
    public function setOpponent($opponent)
    {
        if (is_null($opponent)) {
            throw new \InvalidArgumentException('non-nullable opponent cannot be null');
        }
        $this->container['opponent'] = $opponent;

        return $this;
    }

    /**
     * Gets is_my_turn
     *
     * @return bool
     */
    public function getIsMyTurn()
    {
        return $this->container['is_my_turn'];
    }

    /**
     * Sets is_my_turn
     *
     * @param bool $is_my_turn is_my_turn
     *
     * @return self
     */
    public function setIsMyTurn($is_my_turn)
    {
        if (is_null($is_my_turn)) {
            throw new \InvalidArgumentException('non-nullable is_my_turn cannot be null');
        }
        $this->container['is_my_turn'] = $is_my_turn;

        return $this;
    }

    /**
     * Gets seconds_left
     *
     * @return int
     */
    public function getSecondsLeft()
    {
        return $this->container['seconds_left'];
    }

    /**
     * Sets seconds_left
     *
     * @param int $seconds_left seconds_left
     *
     * @return self
     */
    public function setSecondsLeft($seconds_left)
    {
        if (is_null($seconds_left)) {
            throw new \InvalidArgumentException('non-nullable seconds_left cannot be null');
        }
        $this->container['seconds_left'] = $seconds_left;

        return $this;
    }

    /**
     * Gets tournament_id
     *
     * @return string|null
     */
    public function getTournamentId()
    {
        return $this->container['tournament_id'];
    }

    /**
     * Sets tournament_id
     *
     * @param string|null $tournament_id tournament_id
     *
     * @return self
     */
    public function setTournamentId($tournament_id)
    {
        if (is_null($tournament_id)) {
            throw new \InvalidArgumentException('non-nullable tournament_id cannot be null');
        }
        $this->container['tournament_id'] = $tournament_id;

        return $this;
    }

    /**
     * Gets swiss_id
     *
     * @return string|null
     */
    public function getSwissId()
    {
        return $this->container['swiss_id'];
    }

    /**
     * Sets swiss_id
     *
     * @param string|null $swiss_id swiss_id
     *
     * @return self
     */
    public function setSwissId($swiss_id)
    {
        if (is_null($swiss_id)) {
            throw new \InvalidArgumentException('non-nullable swiss_id cannot be null');
        }
        $this->container['swiss_id'] = $swiss_id;

        return $this;
    }

    /**
     * Gets winner
     *
     * @return \Lichess\Model\GameColor|null
     */
    public function getWinner()
    {
        return $this->container['winner'];
    }

    /**
     * Sets winner
     *
     * @param \Lichess\Model\GameColor|null $winner winner
     *
     * @return self
     */
    public function setWinner($winner)
    {
        if (is_null($winner)) {
            throw new \InvalidArgumentException('non-nullable winner cannot be null');
        }
        $this->container['winner'] = $winner;

        return $this;
    }

    /**
     * Gets rating_diff
     *
     * @return int|null
     */
    public function getRatingDiff()
    {
        return $this->container['rating_diff'];
    }

    /**
     * Sets rating_diff
     *
     * @param int|null $rating_diff rating_diff
     *
     * @return self
     */
    public function setRatingDiff($rating_diff)
    {
        if (is_null($rating_diff)) {
            throw new \InvalidArgumentException('non-nullable rating_diff cannot be null');
        }
        $this->container['rating_diff'] = $rating_diff;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


