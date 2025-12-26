<?php
/**
 * GameJson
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
 * GameJson Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class GameJson implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'GameJson';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'id' => 'string',
        'rated' => 'bool',
        'variant' => '\Lichess\Model\VariantKey',
        'speed' => '\Lichess\Model\Speed',
        'perf' => 'string',
        'created_at' => 'int',
        'last_move_at' => 'int',
        'status' => '\Lichess\Model\GameStatusName',
        'source' => 'string',
        'players' => '\Lichess\Model\GamePlayers',
        'initial_fen' => 'string',
        'winner' => '\Lichess\Model\GameColor',
        'opening' => '\Lichess\Model\GameOpening',
        'moves' => 'string',
        'pgn' => 'string',
        'days_per_turn' => 'int',
        'analysis' => '\Lichess\Model\GameMoveAnalysis[]',
        'tournament' => 'string',
        'swiss' => 'string',
        'clock' => '\Lichess\Model\GameJsonClock',
        'clocks' => 'int[]',
        'division' => '\Lichess\Model\GameJsonDivision'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'id' => null,
        'rated' => null,
        'variant' => null,
        'speed' => null,
        'perf' => null,
        'created_at' => 'int64',
        'last_move_at' => 'int64',
        'status' => null,
        'source' => null,
        'players' => null,
        'initial_fen' => null,
        'winner' => null,
        'opening' => null,
        'moves' => null,
        'pgn' => null,
        'days_per_turn' => null,
        'analysis' => null,
        'tournament' => null,
        'swiss' => null,
        'clock' => null,
        'clocks' => null,
        'division' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'id' => false,
        'rated' => false,
        'variant' => false,
        'speed' => false,
        'perf' => false,
        'created_at' => false,
        'last_move_at' => false,
        'status' => false,
        'source' => false,
        'players' => false,
        'initial_fen' => false,
        'winner' => false,
        'opening' => false,
        'moves' => false,
        'pgn' => false,
        'days_per_turn' => false,
        'analysis' => false,
        'tournament' => false,
        'swiss' => false,
        'clock' => false,
        'clocks' => false,
        'division' => false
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
        'id' => 'id',
        'rated' => 'rated',
        'variant' => 'variant',
        'speed' => 'speed',
        'perf' => 'perf',
        'created_at' => 'createdAt',
        'last_move_at' => 'lastMoveAt',
        'status' => 'status',
        'source' => 'source',
        'players' => 'players',
        'initial_fen' => 'initialFen',
        'winner' => 'winner',
        'opening' => 'opening',
        'moves' => 'moves',
        'pgn' => 'pgn',
        'days_per_turn' => 'daysPerTurn',
        'analysis' => 'analysis',
        'tournament' => 'tournament',
        'swiss' => 'swiss',
        'clock' => 'clock',
        'clocks' => 'clocks',
        'division' => 'division'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'id' => 'setId',
        'rated' => 'setRated',
        'variant' => 'setVariant',
        'speed' => 'setSpeed',
        'perf' => 'setPerf',
        'created_at' => 'setCreatedAt',
        'last_move_at' => 'setLastMoveAt',
        'status' => 'setStatus',
        'source' => 'setSource',
        'players' => 'setPlayers',
        'initial_fen' => 'setInitialFen',
        'winner' => 'setWinner',
        'opening' => 'setOpening',
        'moves' => 'setMoves',
        'pgn' => 'setPgn',
        'days_per_turn' => 'setDaysPerTurn',
        'analysis' => 'setAnalysis',
        'tournament' => 'setTournament',
        'swiss' => 'setSwiss',
        'clock' => 'setClock',
        'clocks' => 'setClocks',
        'division' => 'setDivision'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'id' => 'getId',
        'rated' => 'getRated',
        'variant' => 'getVariant',
        'speed' => 'getSpeed',
        'perf' => 'getPerf',
        'created_at' => 'getCreatedAt',
        'last_move_at' => 'getLastMoveAt',
        'status' => 'getStatus',
        'source' => 'getSource',
        'players' => 'getPlayers',
        'initial_fen' => 'getInitialFen',
        'winner' => 'getWinner',
        'opening' => 'getOpening',
        'moves' => 'getMoves',
        'pgn' => 'getPgn',
        'days_per_turn' => 'getDaysPerTurn',
        'analysis' => 'getAnalysis',
        'tournament' => 'getTournament',
        'swiss' => 'getSwiss',
        'clock' => 'getClock',
        'clocks' => 'getClocks',
        'division' => 'getDivision'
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
        $this->setIfExists('id', $data ?? [], null);
        $this->setIfExists('rated', $data ?? [], null);
        $this->setIfExists('variant', $data ?? [], null);
        $this->setIfExists('speed', $data ?? [], null);
        $this->setIfExists('perf', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('last_move_at', $data ?? [], null);
        $this->setIfExists('status', $data ?? [], null);
        $this->setIfExists('source', $data ?? [], null);
        $this->setIfExists('players', $data ?? [], null);
        $this->setIfExists('initial_fen', $data ?? [], null);
        $this->setIfExists('winner', $data ?? [], null);
        $this->setIfExists('opening', $data ?? [], null);
        $this->setIfExists('moves', $data ?? [], null);
        $this->setIfExists('pgn', $data ?? [], null);
        $this->setIfExists('days_per_turn', $data ?? [], null);
        $this->setIfExists('analysis', $data ?? [], null);
        $this->setIfExists('tournament', $data ?? [], null);
        $this->setIfExists('swiss', $data ?? [], null);
        $this->setIfExists('clock', $data ?? [], null);
        $this->setIfExists('clocks', $data ?? [], null);
        $this->setIfExists('division', $data ?? [], null);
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

        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
        }
        if ($this->container['rated'] === null) {
            $invalidProperties[] = "'rated' can't be null";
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
        if ($this->container['created_at'] === null) {
            $invalidProperties[] = "'created_at' can't be null";
        }
        if ($this->container['last_move_at'] === null) {
            $invalidProperties[] = "'last_move_at' can't be null";
        }
        if ($this->container['status'] === null) {
            $invalidProperties[] = "'status' can't be null";
        }
        if ($this->container['players'] === null) {
            $invalidProperties[] = "'players' can't be null";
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
     * Gets id
     *
     * @return string
     */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param string $id id
     *
     * @return self
     */
    public function setId($id)
    {
        if (is_null($id)) {
            throw new \InvalidArgumentException('non-nullable id cannot be null');
        }
        $this->container['id'] = $id;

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
     * Gets variant
     *
     * @return \Lichess\Model\VariantKey
     */
    public function getVariant()
    {
        return $this->container['variant'];
    }

    /**
     * Sets variant
     *
     * @param \Lichess\Model\VariantKey $variant variant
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
     * @return string
     */
    public function getPerf()
    {
        return $this->container['perf'];
    }

    /**
     * Sets perf
     *
     * @param string $perf perf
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
     * Gets created_at
     *
     * @return int
     */
    public function getCreatedAt()
    {
        return $this->container['created_at'];
    }

    /**
     * Sets created_at
     *
     * @param int $created_at created_at
     *
     * @return self
     */
    public function setCreatedAt($created_at)
    {
        if (is_null($created_at)) {
            throw new \InvalidArgumentException('non-nullable created_at cannot be null');
        }
        $this->container['created_at'] = $created_at;

        return $this;
    }

    /**
     * Gets last_move_at
     *
     * @return int
     */
    public function getLastMoveAt()
    {
        return $this->container['last_move_at'];
    }

    /**
     * Sets last_move_at
     *
     * @param int $last_move_at last_move_at
     *
     * @return self
     */
    public function setLastMoveAt($last_move_at)
    {
        if (is_null($last_move_at)) {
            throw new \InvalidArgumentException('non-nullable last_move_at cannot be null');
        }
        $this->container['last_move_at'] = $last_move_at;

        return $this;
    }

    /**
     * Gets status
     *
     * @return \Lichess\Model\GameStatusName
     */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
     * Sets status
     *
     * @param \Lichess\Model\GameStatusName $status status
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
     * Gets source
     *
     * @return string|null
     */
    public function getSource()
    {
        return $this->container['source'];
    }

    /**
     * Sets source
     *
     * @param string|null $source source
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
     * Gets players
     *
     * @return \Lichess\Model\GamePlayers
     */
    public function getPlayers()
    {
        return $this->container['players'];
    }

    /**
     * Sets players
     *
     * @param \Lichess\Model\GamePlayers $players players
     *
     * @return self
     */
    public function setPlayers($players)
    {
        if (is_null($players)) {
            throw new \InvalidArgumentException('non-nullable players cannot be null');
        }
        $this->container['players'] = $players;

        return $this;
    }

    /**
     * Gets initial_fen
     *
     * @return string|null
     */
    public function getInitialFen()
    {
        return $this->container['initial_fen'];
    }

    /**
     * Sets initial_fen
     *
     * @param string|null $initial_fen initial_fen
     *
     * @return self
     */
    public function setInitialFen($initial_fen)
    {
        if (is_null($initial_fen)) {
            throw new \InvalidArgumentException('non-nullable initial_fen cannot be null');
        }
        $this->container['initial_fen'] = $initial_fen;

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
     * Gets opening
     *
     * @return \Lichess\Model\GameOpening|null
     */
    public function getOpening()
    {
        return $this->container['opening'];
    }

    /**
     * Sets opening
     *
     * @param \Lichess\Model\GameOpening|null $opening opening
     *
     * @return self
     */
    public function setOpening($opening)
    {
        if (is_null($opening)) {
            throw new \InvalidArgumentException('non-nullable opening cannot be null');
        }
        $this->container['opening'] = $opening;

        return $this;
    }

    /**
     * Gets moves
     *
     * @return string|null
     */
    public function getMoves()
    {
        return $this->container['moves'];
    }

    /**
     * Sets moves
     *
     * @param string|null $moves moves
     *
     * @return self
     */
    public function setMoves($moves)
    {
        if (is_null($moves)) {
            throw new \InvalidArgumentException('non-nullable moves cannot be null');
        }
        $this->container['moves'] = $moves;

        return $this;
    }

    /**
     * Gets pgn
     *
     * @return string|null
     */
    public function getPgn()
    {
        return $this->container['pgn'];
    }

    /**
     * Sets pgn
     *
     * @param string|null $pgn pgn
     *
     * @return self
     */
    public function setPgn($pgn)
    {
        if (is_null($pgn)) {
            throw new \InvalidArgumentException('non-nullable pgn cannot be null');
        }
        $this->container['pgn'] = $pgn;

        return $this;
    }

    /**
     * Gets days_per_turn
     *
     * @return int|null
     */
    public function getDaysPerTurn()
    {
        return $this->container['days_per_turn'];
    }

    /**
     * Sets days_per_turn
     *
     * @param int|null $days_per_turn days_per_turn
     *
     * @return self
     */
    public function setDaysPerTurn($days_per_turn)
    {
        if (is_null($days_per_turn)) {
            throw new \InvalidArgumentException('non-nullable days_per_turn cannot be null');
        }
        $this->container['days_per_turn'] = $days_per_turn;

        return $this;
    }

    /**
     * Gets analysis
     *
     * @return \Lichess\Model\GameMoveAnalysis[]|null
     */
    public function getAnalysis()
    {
        return $this->container['analysis'];
    }

    /**
     * Sets analysis
     *
     * @param \Lichess\Model\GameMoveAnalysis[]|null $analysis analysis
     *
     * @return self
     */
    public function setAnalysis($analysis)
    {
        if (is_null($analysis)) {
            throw new \InvalidArgumentException('non-nullable analysis cannot be null');
        }
        $this->container['analysis'] = $analysis;

        return $this;
    }

    /**
     * Gets tournament
     *
     * @return string|null
     */
    public function getTournament()
    {
        return $this->container['tournament'];
    }

    /**
     * Sets tournament
     *
     * @param string|null $tournament tournament
     *
     * @return self
     */
    public function setTournament($tournament)
    {
        if (is_null($tournament)) {
            throw new \InvalidArgumentException('non-nullable tournament cannot be null');
        }
        $this->container['tournament'] = $tournament;

        return $this;
    }

    /**
     * Gets swiss
     *
     * @return string|null
     */
    public function getSwiss()
    {
        return $this->container['swiss'];
    }

    /**
     * Sets swiss
     *
     * @param string|null $swiss swiss
     *
     * @return self
     */
    public function setSwiss($swiss)
    {
        if (is_null($swiss)) {
            throw new \InvalidArgumentException('non-nullable swiss cannot be null');
        }
        $this->container['swiss'] = $swiss;

        return $this;
    }

    /**
     * Gets clock
     *
     * @return \Lichess\Model\GameJsonClock|null
     */
    public function getClock()
    {
        return $this->container['clock'];
    }

    /**
     * Sets clock
     *
     * @param \Lichess\Model\GameJsonClock|null $clock clock
     *
     * @return self
     */
    public function setClock($clock)
    {
        if (is_null($clock)) {
            throw new \InvalidArgumentException('non-nullable clock cannot be null');
        }
        $this->container['clock'] = $clock;

        return $this;
    }

    /**
     * Gets clocks
     *
     * @return int[]|null
     */
    public function getClocks()
    {
        return $this->container['clocks'];
    }

    /**
     * Sets clocks
     *
     * @param int[]|null $clocks clocks
     *
     * @return self
     */
    public function setClocks($clocks)
    {
        if (is_null($clocks)) {
            throw new \InvalidArgumentException('non-nullable clocks cannot be null');
        }
        $this->container['clocks'] = $clocks;

        return $this;
    }

    /**
     * Gets division
     *
     * @return \Lichess\Model\GameJsonDivision|null
     */
    public function getDivision()
    {
        return $this->container['division'];
    }

    /**
     * Sets division
     *
     * @param \Lichess\Model\GameJsonDivision|null $division division
     *
     * @return self
     */
    public function setDivision($division)
    {
        if (is_null($division)) {
            throw new \InvalidArgumentException('non-nullable division cannot be null');
        }
        $this->container['division'] = $division;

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


