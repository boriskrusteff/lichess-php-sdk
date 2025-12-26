<?php
/**
 * SwissTournament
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
 * SwissTournament Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class SwissTournament implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'SwissTournament';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'id' => 'string',
        'created_by' => 'string',
        'starts_at' => 'string',
        'name' => 'string',
        'clock' => '\Lichess\Model\SwissTournamentClock',
        'variant' => 'string',
        'round' => 'float',
        'nb_rounds' => 'float',
        'nb_players' => 'float',
        'nb_ongoing' => 'float',
        'status' => '\Lichess\Model\SwissStatus',
        'stats' => '\Lichess\Model\SwissTournamentStats',
        'rated' => 'bool',
        'verdicts' => '\Lichess\Model\Verdicts',
        'next_round' => '\Lichess\Model\SwissTournamentNextRound'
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
        'created_by' => null,
        'starts_at' => null,
        'name' => null,
        'clock' => null,
        'variant' => null,
        'round' => null,
        'nb_rounds' => null,
        'nb_players' => null,
        'nb_ongoing' => null,
        'status' => null,
        'stats' => null,
        'rated' => null,
        'verdicts' => null,
        'next_round' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'id' => false,
        'created_by' => false,
        'starts_at' => false,
        'name' => false,
        'clock' => false,
        'variant' => false,
        'round' => false,
        'nb_rounds' => false,
        'nb_players' => false,
        'nb_ongoing' => false,
        'status' => false,
        'stats' => false,
        'rated' => false,
        'verdicts' => false,
        'next_round' => false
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
        'created_by' => 'createdBy',
        'starts_at' => 'startsAt',
        'name' => 'name',
        'clock' => 'clock',
        'variant' => 'variant',
        'round' => 'round',
        'nb_rounds' => 'nbRounds',
        'nb_players' => 'nbPlayers',
        'nb_ongoing' => 'nbOngoing',
        'status' => 'status',
        'stats' => 'stats',
        'rated' => 'rated',
        'verdicts' => 'verdicts',
        'next_round' => 'nextRound'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'id' => 'setId',
        'created_by' => 'setCreatedBy',
        'starts_at' => 'setStartsAt',
        'name' => 'setName',
        'clock' => 'setClock',
        'variant' => 'setVariant',
        'round' => 'setRound',
        'nb_rounds' => 'setNbRounds',
        'nb_players' => 'setNbPlayers',
        'nb_ongoing' => 'setNbOngoing',
        'status' => 'setStatus',
        'stats' => 'setStats',
        'rated' => 'setRated',
        'verdicts' => 'setVerdicts',
        'next_round' => 'setNextRound'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'id' => 'getId',
        'created_by' => 'getCreatedBy',
        'starts_at' => 'getStartsAt',
        'name' => 'getName',
        'clock' => 'getClock',
        'variant' => 'getVariant',
        'round' => 'getRound',
        'nb_rounds' => 'getNbRounds',
        'nb_players' => 'getNbPlayers',
        'nb_ongoing' => 'getNbOngoing',
        'status' => 'getStatus',
        'stats' => 'getStats',
        'rated' => 'getRated',
        'verdicts' => 'getVerdicts',
        'next_round' => 'getNextRound'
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
        $this->setIfExists('created_by', $data ?? [], null);
        $this->setIfExists('starts_at', $data ?? [], null);
        $this->setIfExists('name', $data ?? [], null);
        $this->setIfExists('clock', $data ?? [], null);
        $this->setIfExists('variant', $data ?? [], null);
        $this->setIfExists('round', $data ?? [], null);
        $this->setIfExists('nb_rounds', $data ?? [], null);
        $this->setIfExists('nb_players', $data ?? [], null);
        $this->setIfExists('nb_ongoing', $data ?? [], null);
        $this->setIfExists('status', $data ?? [], null);
        $this->setIfExists('stats', $data ?? [], null);
        $this->setIfExists('rated', $data ?? [], null);
        $this->setIfExists('verdicts', $data ?? [], null);
        $this->setIfExists('next_round', $data ?? [], null);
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
        if ($this->container['created_by'] === null) {
            $invalidProperties[] = "'created_by' can't be null";
        }
        if ($this->container['starts_at'] === null) {
            $invalidProperties[] = "'starts_at' can't be null";
        }
        if ($this->container['name'] === null) {
            $invalidProperties[] = "'name' can't be null";
        }
        if ($this->container['clock'] === null) {
            $invalidProperties[] = "'clock' can't be null";
        }
        if ($this->container['variant'] === null) {
            $invalidProperties[] = "'variant' can't be null";
        }
        if ($this->container['round'] === null) {
            $invalidProperties[] = "'round' can't be null";
        }
        if ($this->container['nb_rounds'] === null) {
            $invalidProperties[] = "'nb_rounds' can't be null";
        }
        if ($this->container['nb_players'] === null) {
            $invalidProperties[] = "'nb_players' can't be null";
        }
        if ($this->container['nb_ongoing'] === null) {
            $invalidProperties[] = "'nb_ongoing' can't be null";
        }
        if ($this->container['status'] === null) {
            $invalidProperties[] = "'status' can't be null";
        }
        if ($this->container['rated'] === null) {
            $invalidProperties[] = "'rated' can't be null";
        }
        if ($this->container['verdicts'] === null) {
            $invalidProperties[] = "'verdicts' can't be null";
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
     * Gets created_by
     *
     * @return string
     */
    public function getCreatedBy()
    {
        return $this->container['created_by'];
    }

    /**
     * Sets created_by
     *
     * @param string $created_by created_by
     *
     * @return self
     */
    public function setCreatedBy($created_by)
    {
        if (is_null($created_by)) {
            throw new \InvalidArgumentException('non-nullable created_by cannot be null');
        }
        $this->container['created_by'] = $created_by;

        return $this;
    }

    /**
     * Gets starts_at
     *
     * @return string
     */
    public function getStartsAt()
    {
        return $this->container['starts_at'];
    }

    /**
     * Sets starts_at
     *
     * @param string $starts_at starts_at
     *
     * @return self
     */
    public function setStartsAt($starts_at)
    {
        if (is_null($starts_at)) {
            throw new \InvalidArgumentException('non-nullable starts_at cannot be null');
        }
        $this->container['starts_at'] = $starts_at;

        return $this;
    }

    /**
     * Gets name
     *
     * @return string
     */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
     * Sets name
     *
     * @param string $name name
     *
     * @return self
     */
    public function setName($name)
    {
        if (is_null($name)) {
            throw new \InvalidArgumentException('non-nullable name cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * Gets clock
     *
     * @return \Lichess\Model\SwissTournamentClock
     */
    public function getClock()
    {
        return $this->container['clock'];
    }

    /**
     * Sets clock
     *
     * @param \Lichess\Model\SwissTournamentClock $clock clock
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
     * Gets variant
     *
     * @return string
     */
    public function getVariant()
    {
        return $this->container['variant'];
    }

    /**
     * Sets variant
     *
     * @param string $variant variant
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
     * Gets round
     *
     * @return float
     */
    public function getRound()
    {
        return $this->container['round'];
    }

    /**
     * Sets round
     *
     * @param float $round round
     *
     * @return self
     */
    public function setRound($round)
    {
        if (is_null($round)) {
            throw new \InvalidArgumentException('non-nullable round cannot be null');
        }
        $this->container['round'] = $round;

        return $this;
    }

    /**
     * Gets nb_rounds
     *
     * @return float
     */
    public function getNbRounds()
    {
        return $this->container['nb_rounds'];
    }

    /**
     * Sets nb_rounds
     *
     * @param float $nb_rounds nb_rounds
     *
     * @return self
     */
    public function setNbRounds($nb_rounds)
    {
        if (is_null($nb_rounds)) {
            throw new \InvalidArgumentException('non-nullable nb_rounds cannot be null');
        }
        $this->container['nb_rounds'] = $nb_rounds;

        return $this;
    }

    /**
     * Gets nb_players
     *
     * @return float
     */
    public function getNbPlayers()
    {
        return $this->container['nb_players'];
    }

    /**
     * Sets nb_players
     *
     * @param float $nb_players nb_players
     *
     * @return self
     */
    public function setNbPlayers($nb_players)
    {
        if (is_null($nb_players)) {
            throw new \InvalidArgumentException('non-nullable nb_players cannot be null');
        }
        $this->container['nb_players'] = $nb_players;

        return $this;
    }

    /**
     * Gets nb_ongoing
     *
     * @return float
     */
    public function getNbOngoing()
    {
        return $this->container['nb_ongoing'];
    }

    /**
     * Sets nb_ongoing
     *
     * @param float $nb_ongoing nb_ongoing
     *
     * @return self
     */
    public function setNbOngoing($nb_ongoing)
    {
        if (is_null($nb_ongoing)) {
            throw new \InvalidArgumentException('non-nullable nb_ongoing cannot be null');
        }
        $this->container['nb_ongoing'] = $nb_ongoing;

        return $this;
    }

    /**
     * Gets status
     *
     * @return \Lichess\Model\SwissStatus
     */
    public function getStatus()
    {
        return $this->container['status'];
    }

    /**
     * Sets status
     *
     * @param \Lichess\Model\SwissStatus $status status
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
     * Gets stats
     *
     * @return \Lichess\Model\SwissTournamentStats|null
     */
    public function getStats()
    {
        return $this->container['stats'];
    }

    /**
     * Sets stats
     *
     * @param \Lichess\Model\SwissTournamentStats|null $stats stats
     *
     * @return self
     */
    public function setStats($stats)
    {
        if (is_null($stats)) {
            throw new \InvalidArgumentException('non-nullable stats cannot be null');
        }
        $this->container['stats'] = $stats;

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
     * Gets verdicts
     *
     * @return \Lichess\Model\Verdicts
     */
    public function getVerdicts()
    {
        return $this->container['verdicts'];
    }

    /**
     * Sets verdicts
     *
     * @param \Lichess\Model\Verdicts $verdicts verdicts
     *
     * @return self
     */
    public function setVerdicts($verdicts)
    {
        if (is_null($verdicts)) {
            throw new \InvalidArgumentException('non-nullable verdicts cannot be null');
        }
        $this->container['verdicts'] = $verdicts;

        return $this;
    }

    /**
     * Gets next_round
     *
     * @return \Lichess\Model\SwissTournamentNextRound|null
     */
    public function getNextRound()
    {
        return $this->container['next_round'];
    }

    /**
     * Sets next_round
     *
     * @param \Lichess\Model\SwissTournamentNextRound|null $next_round next_round
     *
     * @return self
     */
    public function setNextRound($next_round)
    {
        if (is_null($next_round)) {
            throw new \InvalidArgumentException('non-nullable next_round cannot be null');
        }
        $this->container['next_round'] = $next_round;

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


