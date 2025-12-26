<?php
/**
 * BoardGameStream200Response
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
 * BoardGameStream200Response Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class BoardGameStream200Response implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'boardGameStream_200_response';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'type' => 'string',
        'id' => 'string',
        'variant' => '\Lichess\Model\Variant',
        'clock' => '\Lichess\Model\GameFullEventClock',
        'speed' => '\Lichess\Model\Speed',
        'perf' => '\Lichess\Model\GameFullEventPerf',
        'rated' => 'bool',
        'created_at' => 'int',
        'white' => '\Lichess\Model\GameEventPlayer',
        'black' => '\Lichess\Model\GameEventPlayer',
        'initial_fen' => 'string',
        'state' => '\Lichess\Model\GameStateEvent',
        'days_per_turn' => 'int',
        'tournament_id' => 'string',
        'moves' => 'string',
        'wtime' => 'int',
        'btime' => 'int',
        'winc' => 'int',
        'binc' => 'int',
        'status' => '\Lichess\Model\GameStatusName',
        'winner' => '\Lichess\Model\GameColor',
        'wdraw' => 'bool',
        'bdraw' => 'bool',
        'wtakeback' => 'bool',
        'btakeback' => 'bool',
        'expiration' => '\Lichess\Model\GameStateEventExpiration',
        'room' => 'string',
        'username' => 'string',
        'text' => 'string',
        'gone' => 'bool',
        'claim_win_in_seconds' => 'int'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'type' => null,
        'id' => null,
        'variant' => null,
        'clock' => null,
        'speed' => null,
        'perf' => null,
        'rated' => null,
        'created_at' => 'int64',
        'white' => null,
        'black' => null,
        'initial_fen' => null,
        'state' => null,
        'days_per_turn' => null,
        'tournament_id' => null,
        'moves' => null,
        'wtime' => null,
        'btime' => null,
        'winc' => null,
        'binc' => null,
        'status' => null,
        'winner' => null,
        'wdraw' => null,
        'bdraw' => null,
        'wtakeback' => null,
        'btakeback' => null,
        'expiration' => null,
        'room' => null,
        'username' => null,
        'text' => null,
        'gone' => null,
        'claim_win_in_seconds' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'type' => false,
        'id' => false,
        'variant' => false,
        'clock' => false,
        'speed' => false,
        'perf' => false,
        'rated' => false,
        'created_at' => false,
        'white' => false,
        'black' => false,
        'initial_fen' => false,
        'state' => false,
        'days_per_turn' => false,
        'tournament_id' => false,
        'moves' => false,
        'wtime' => false,
        'btime' => false,
        'winc' => false,
        'binc' => false,
        'status' => false,
        'winner' => false,
        'wdraw' => false,
        'bdraw' => false,
        'wtakeback' => false,
        'btakeback' => false,
        'expiration' => false,
        'room' => false,
        'username' => false,
        'text' => false,
        'gone' => false,
        'claim_win_in_seconds' => false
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
        'type' => 'type',
        'id' => 'id',
        'variant' => 'variant',
        'clock' => 'clock',
        'speed' => 'speed',
        'perf' => 'perf',
        'rated' => 'rated',
        'created_at' => 'createdAt',
        'white' => 'white',
        'black' => 'black',
        'initial_fen' => 'initialFen',
        'state' => 'state',
        'days_per_turn' => 'daysPerTurn',
        'tournament_id' => 'tournamentId',
        'moves' => 'moves',
        'wtime' => 'wtime',
        'btime' => 'btime',
        'winc' => 'winc',
        'binc' => 'binc',
        'status' => 'status',
        'winner' => 'winner',
        'wdraw' => 'wdraw',
        'bdraw' => 'bdraw',
        'wtakeback' => 'wtakeback',
        'btakeback' => 'btakeback',
        'expiration' => 'expiration',
        'room' => 'room',
        'username' => 'username',
        'text' => 'text',
        'gone' => 'gone',
        'claim_win_in_seconds' => 'claimWinInSeconds'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'type' => 'setType',
        'id' => 'setId',
        'variant' => 'setVariant',
        'clock' => 'setClock',
        'speed' => 'setSpeed',
        'perf' => 'setPerf',
        'rated' => 'setRated',
        'created_at' => 'setCreatedAt',
        'white' => 'setWhite',
        'black' => 'setBlack',
        'initial_fen' => 'setInitialFen',
        'state' => 'setState',
        'days_per_turn' => 'setDaysPerTurn',
        'tournament_id' => 'setTournamentId',
        'moves' => 'setMoves',
        'wtime' => 'setWtime',
        'btime' => 'setBtime',
        'winc' => 'setWinc',
        'binc' => 'setBinc',
        'status' => 'setStatus',
        'winner' => 'setWinner',
        'wdraw' => 'setWdraw',
        'bdraw' => 'setBdraw',
        'wtakeback' => 'setWtakeback',
        'btakeback' => 'setBtakeback',
        'expiration' => 'setExpiration',
        'room' => 'setRoom',
        'username' => 'setUsername',
        'text' => 'setText',
        'gone' => 'setGone',
        'claim_win_in_seconds' => 'setClaimWinInSeconds'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'type' => 'getType',
        'id' => 'getId',
        'variant' => 'getVariant',
        'clock' => 'getClock',
        'speed' => 'getSpeed',
        'perf' => 'getPerf',
        'rated' => 'getRated',
        'created_at' => 'getCreatedAt',
        'white' => 'getWhite',
        'black' => 'getBlack',
        'initial_fen' => 'getInitialFen',
        'state' => 'getState',
        'days_per_turn' => 'getDaysPerTurn',
        'tournament_id' => 'getTournamentId',
        'moves' => 'getMoves',
        'wtime' => 'getWtime',
        'btime' => 'getBtime',
        'winc' => 'getWinc',
        'binc' => 'getBinc',
        'status' => 'getStatus',
        'winner' => 'getWinner',
        'wdraw' => 'getWdraw',
        'bdraw' => 'getBdraw',
        'wtakeback' => 'getWtakeback',
        'btakeback' => 'getBtakeback',
        'expiration' => 'getExpiration',
        'room' => 'getRoom',
        'username' => 'getUsername',
        'text' => 'getText',
        'gone' => 'getGone',
        'claim_win_in_seconds' => 'getClaimWinInSeconds'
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

    public const TYPE_GAME_FULL = 'gameFull';
    public const TYPE_GAME_STATE = 'gameState';
    public const TYPE_CHAT_LINE = 'chatLine';
    public const TYPE_OPPONENT_GONE = 'opponentGone';
    public const ROOM_PLAYER = 'player';
    public const ROOM_SPECTATOR = 'spectator';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getTypeAllowableValues()
    {
        return [
            self::TYPE_GAME_FULL,
            self::TYPE_GAME_STATE,
            self::TYPE_CHAT_LINE,
            self::TYPE_OPPONENT_GONE,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getRoomAllowableValues()
    {
        return [
            self::ROOM_PLAYER,
            self::ROOM_SPECTATOR,
        ];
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
        $this->setIfExists('type', $data ?? [], null);
        $this->setIfExists('id', $data ?? [], null);
        $this->setIfExists('variant', $data ?? [], null);
        $this->setIfExists('clock', $data ?? [], null);
        $this->setIfExists('speed', $data ?? [], null);
        $this->setIfExists('perf', $data ?? [], null);
        $this->setIfExists('rated', $data ?? [], null);
        $this->setIfExists('created_at', $data ?? [], null);
        $this->setIfExists('white', $data ?? [], null);
        $this->setIfExists('black', $data ?? [], null);
        $this->setIfExists('initial_fen', $data ?? [], 'startpos');
        $this->setIfExists('state', $data ?? [], null);
        $this->setIfExists('days_per_turn', $data ?? [], null);
        $this->setIfExists('tournament_id', $data ?? [], null);
        $this->setIfExists('moves', $data ?? [], null);
        $this->setIfExists('wtime', $data ?? [], null);
        $this->setIfExists('btime', $data ?? [], null);
        $this->setIfExists('winc', $data ?? [], null);
        $this->setIfExists('binc', $data ?? [], null);
        $this->setIfExists('status', $data ?? [], null);
        $this->setIfExists('winner', $data ?? [], null);
        $this->setIfExists('wdraw', $data ?? [], null);
        $this->setIfExists('bdraw', $data ?? [], null);
        $this->setIfExists('wtakeback', $data ?? [], null);
        $this->setIfExists('btakeback', $data ?? [], null);
        $this->setIfExists('expiration', $data ?? [], null);
        $this->setIfExists('room', $data ?? [], null);
        $this->setIfExists('username', $data ?? [], null);
        $this->setIfExists('text', $data ?? [], null);
        $this->setIfExists('gone', $data ?? [], null);
        $this->setIfExists('claim_win_in_seconds', $data ?? [], null);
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

        if ($this->container['type'] === null) {
            $invalidProperties[] = "'type' can't be null";
        }
        $allowedValues = $this->getTypeAllowableValues();
        if (!is_null($this->container['type']) && !in_array($this->container['type'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'type', must be one of '%s'",
                $this->container['type'],
                implode("', '", $allowedValues)
            );
        }

        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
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
        if ($this->container['created_at'] === null) {
            $invalidProperties[] = "'created_at' can't be null";
        }
        if ($this->container['white'] === null) {
            $invalidProperties[] = "'white' can't be null";
        }
        if ($this->container['black'] === null) {
            $invalidProperties[] = "'black' can't be null";
        }
        if ($this->container['initial_fen'] === null) {
            $invalidProperties[] = "'initial_fen' can't be null";
        }
        if ($this->container['state'] === null) {
            $invalidProperties[] = "'state' can't be null";
        }
        if ($this->container['moves'] === null) {
            $invalidProperties[] = "'moves' can't be null";
        }
        if ($this->container['wtime'] === null) {
            $invalidProperties[] = "'wtime' can't be null";
        }
        if ($this->container['btime'] === null) {
            $invalidProperties[] = "'btime' can't be null";
        }
        if ($this->container['winc'] === null) {
            $invalidProperties[] = "'winc' can't be null";
        }
        if ($this->container['binc'] === null) {
            $invalidProperties[] = "'binc' can't be null";
        }
        if ($this->container['status'] === null) {
            $invalidProperties[] = "'status' can't be null";
        }
        if ($this->container['room'] === null) {
            $invalidProperties[] = "'room' can't be null";
        }
        $allowedValues = $this->getRoomAllowableValues();
        if (!is_null($this->container['room']) && !in_array($this->container['room'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'room', must be one of '%s'",
                $this->container['room'],
                implode("', '", $allowedValues)
            );
        }

        if ($this->container['username'] === null) {
            $invalidProperties[] = "'username' can't be null";
        }
        if ($this->container['text'] === null) {
            $invalidProperties[] = "'text' can't be null";
        }
        if ($this->container['gone'] === null) {
            $invalidProperties[] = "'gone' can't be null";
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
     * Gets type
     *
     * @return string
     */
    public function getType()
    {
        return $this->container['type'];
    }

    /**
     * Sets type
     *
     * @param string $type type
     *
     * @return self
     */
    public function setType($type)
    {
        if (is_null($type)) {
            throw new \InvalidArgumentException('non-nullable type cannot be null');
        }
        $allowedValues = $this->getTypeAllowableValues();
        if (!in_array($type, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'type', must be one of '%s'",
                    $type,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['type'] = $type;

        return $this;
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
     * Gets clock
     *
     * @return \Lichess\Model\GameFullEventClock|null
     */
    public function getClock()
    {
        return $this->container['clock'];
    }

    /**
     * Sets clock
     *
     * @param \Lichess\Model\GameFullEventClock|null $clock clock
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
     * @return \Lichess\Model\GameFullEventPerf
     */
    public function getPerf()
    {
        return $this->container['perf'];
    }

    /**
     * Sets perf
     *
     * @param \Lichess\Model\GameFullEventPerf $perf perf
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
     * Gets white
     *
     * @return \Lichess\Model\GameEventPlayer
     */
    public function getWhite()
    {
        return $this->container['white'];
    }

    /**
     * Sets white
     *
     * @param \Lichess\Model\GameEventPlayer $white white
     *
     * @return self
     */
    public function setWhite($white)
    {
        if (is_null($white)) {
            throw new \InvalidArgumentException('non-nullable white cannot be null');
        }
        $this->container['white'] = $white;

        return $this;
    }

    /**
     * Gets black
     *
     * @return \Lichess\Model\GameEventPlayer
     */
    public function getBlack()
    {
        return $this->container['black'];
    }

    /**
     * Sets black
     *
     * @param \Lichess\Model\GameEventPlayer $black black
     *
     * @return self
     */
    public function setBlack($black)
    {
        if (is_null($black)) {
            throw new \InvalidArgumentException('non-nullable black cannot be null');
        }
        $this->container['black'] = $black;

        return $this;
    }

    /**
     * Gets initial_fen
     *
     * @return string
     */
    public function getInitialFen()
    {
        return $this->container['initial_fen'];
    }

    /**
     * Sets initial_fen
     *
     * @param string $initial_fen initial_fen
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
     * Gets state
     *
     * @return \Lichess\Model\GameStateEvent
     */
    public function getState()
    {
        return $this->container['state'];
    }

    /**
     * Sets state
     *
     * @param \Lichess\Model\GameStateEvent $state state
     *
     * @return self
     */
    public function setState($state)
    {
        if (is_null($state)) {
            throw new \InvalidArgumentException('non-nullable state cannot be null');
        }
        $this->container['state'] = $state;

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
     * @param int|null $days_per_turn If the game is correspondence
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
     * Gets moves
     *
     * @return string
     */
    public function getMoves()
    {
        return $this->container['moves'];
    }

    /**
     * Sets moves
     *
     * @param string $moves Current moves in UCI format (King to rook for Chess690-compatible castling notation)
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
     * Gets wtime
     *
     * @return int
     */
    public function getWtime()
    {
        return $this->container['wtime'];
    }

    /**
     * Sets wtime
     *
     * @param int $wtime Integer of milliseconds White has left on the clock
     *
     * @return self
     */
    public function setWtime($wtime)
    {
        if (is_null($wtime)) {
            throw new \InvalidArgumentException('non-nullable wtime cannot be null');
        }
        $this->container['wtime'] = $wtime;

        return $this;
    }

    /**
     * Gets btime
     *
     * @return int
     */
    public function getBtime()
    {
        return $this->container['btime'];
    }

    /**
     * Sets btime
     *
     * @param int $btime Integer of milliseconds Black has left on the clock
     *
     * @return self
     */
    public function setBtime($btime)
    {
        if (is_null($btime)) {
            throw new \InvalidArgumentException('non-nullable btime cannot be null');
        }
        $this->container['btime'] = $btime;

        return $this;
    }

    /**
     * Gets winc
     *
     * @return int
     */
    public function getWinc()
    {
        return $this->container['winc'];
    }

    /**
     * Sets winc
     *
     * @param int $winc Integer of White Fisher increment.
     *
     * @return self
     */
    public function setWinc($winc)
    {
        if (is_null($winc)) {
            throw new \InvalidArgumentException('non-nullable winc cannot be null');
        }
        $this->container['winc'] = $winc;

        return $this;
    }

    /**
     * Gets binc
     *
     * @return int
     */
    public function getBinc()
    {
        return $this->container['binc'];
    }

    /**
     * Sets binc
     *
     * @param int $binc Integer of Black Fisher increment.
     *
     * @return self
     */
    public function setBinc($binc)
    {
        if (is_null($binc)) {
            throw new \InvalidArgumentException('non-nullable binc cannot be null');
        }
        $this->container['binc'] = $binc;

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
     * @param \Lichess\Model\GameColor|null $winner Color of the winner, if any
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
     * Gets wdraw
     *
     * @return bool|null
     */
    public function getWdraw()
    {
        return $this->container['wdraw'];
    }

    /**
     * Sets wdraw
     *
     * @param bool|null $wdraw true if white is offering draw, else omitted
     *
     * @return self
     */
    public function setWdraw($wdraw)
    {
        if (is_null($wdraw)) {
            throw new \InvalidArgumentException('non-nullable wdraw cannot be null');
        }
        $this->container['wdraw'] = $wdraw;

        return $this;
    }

    /**
     * Gets bdraw
     *
     * @return bool|null
     */
    public function getBdraw()
    {
        return $this->container['bdraw'];
    }

    /**
     * Sets bdraw
     *
     * @param bool|null $bdraw true if black is offering draw, else omitted
     *
     * @return self
     */
    public function setBdraw($bdraw)
    {
        if (is_null($bdraw)) {
            throw new \InvalidArgumentException('non-nullable bdraw cannot be null');
        }
        $this->container['bdraw'] = $bdraw;

        return $this;
    }

    /**
     * Gets wtakeback
     *
     * @return bool|null
     */
    public function getWtakeback()
    {
        return $this->container['wtakeback'];
    }

    /**
     * Sets wtakeback
     *
     * @param bool|null $wtakeback true if white is proposing takeback, else omitted
     *
     * @return self
     */
    public function setWtakeback($wtakeback)
    {
        if (is_null($wtakeback)) {
            throw new \InvalidArgumentException('non-nullable wtakeback cannot be null');
        }
        $this->container['wtakeback'] = $wtakeback;

        return $this;
    }

    /**
     * Gets btakeback
     *
     * @return bool|null
     */
    public function getBtakeback()
    {
        return $this->container['btakeback'];
    }

    /**
     * Sets btakeback
     *
     * @param bool|null $btakeback true if black is proposing takeback, else omitted
     *
     * @return self
     */
    public function setBtakeback($btakeback)
    {
        if (is_null($btakeback)) {
            throw new \InvalidArgumentException('non-nullable btakeback cannot be null');
        }
        $this->container['btakeback'] = $btakeback;

        return $this;
    }

    /**
     * Gets expiration
     *
     * @return \Lichess\Model\GameStateEventExpiration|null
     */
    public function getExpiration()
    {
        return $this->container['expiration'];
    }

    /**
     * Sets expiration
     *
     * @param \Lichess\Model\GameStateEventExpiration|null $expiration expiration
     *
     * @return self
     */
    public function setExpiration($expiration)
    {
        if (is_null($expiration)) {
            throw new \InvalidArgumentException('non-nullable expiration cannot be null');
        }
        $this->container['expiration'] = $expiration;

        return $this;
    }

    /**
     * Gets room
     *
     * @return string
     */
    public function getRoom()
    {
        return $this->container['room'];
    }

    /**
     * Sets room
     *
     * @param string $room room
     *
     * @return self
     */
    public function setRoom($room)
    {
        if (is_null($room)) {
            throw new \InvalidArgumentException('non-nullable room cannot be null');
        }
        $allowedValues = $this->getRoomAllowableValues();
        if (!in_array($room, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'room', must be one of '%s'",
                    $room,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['room'] = $room;

        return $this;
    }

    /**
     * Gets username
     *
     * @return string
     */
    public function getUsername()
    {
        return $this->container['username'];
    }

    /**
     * Sets username
     *
     * @param string $username username
     *
     * @return self
     */
    public function setUsername($username)
    {
        if (is_null($username)) {
            throw new \InvalidArgumentException('non-nullable username cannot be null');
        }
        $this->container['username'] = $username;

        return $this;
    }

    /**
     * Gets text
     *
     * @return string
     */
    public function getText()
    {
        return $this->container['text'];
    }

    /**
     * Sets text
     *
     * @param string $text text
     *
     * @return self
     */
    public function setText($text)
    {
        if (is_null($text)) {
            throw new \InvalidArgumentException('non-nullable text cannot be null');
        }
        $this->container['text'] = $text;

        return $this;
    }

    /**
     * Gets gone
     *
     * @return bool
     */
    public function getGone()
    {
        return $this->container['gone'];
    }

    /**
     * Sets gone
     *
     * @param bool $gone gone
     *
     * @return self
     */
    public function setGone($gone)
    {
        if (is_null($gone)) {
            throw new \InvalidArgumentException('non-nullable gone cannot be null');
        }
        $this->container['gone'] = $gone;

        return $this;
    }

    /**
     * Gets claim_win_in_seconds
     *
     * @return int|null
     */
    public function getClaimWinInSeconds()
    {
        return $this->container['claim_win_in_seconds'];
    }

    /**
     * Sets claim_win_in_seconds
     *
     * @param int|null $claim_win_in_seconds claim_win_in_seconds
     *
     * @return self
     */
    public function setClaimWinInSeconds($claim_win_in_seconds)
    {
        if (is_null($claim_win_in_seconds)) {
            throw new \InvalidArgumentException('non-nullable claim_win_in_seconds cannot be null');
        }
        $this->container['claim_win_in_seconds'] = $claim_win_in_seconds;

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


