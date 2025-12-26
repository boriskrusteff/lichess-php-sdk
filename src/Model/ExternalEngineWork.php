<?php
/**
 * ExternalEngineWork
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
 * ExternalEngineWork Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class ExternalEngineWork implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'ExternalEngineWork';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'movetime' => 'int',
        'session_id' => 'string',
        'threads' => 'int',
        'hash' => 'int',
        'multi_pv' => 'int',
        'variant' => '\Lichess\Model\UciVariant',
        'initial_fen' => 'string',
        'moves' => 'string[]',
        'depth' => 'int',
        'nodes' => 'int'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'movetime' => null,
        'session_id' => null,
        'threads' => null,
        'hash' => null,
        'multi_pv' => null,
        'variant' => null,
        'initial_fen' => null,
        'moves' => null,
        'depth' => null,
        'nodes' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'movetime' => false,
        'session_id' => false,
        'threads' => false,
        'hash' => false,
        'multi_pv' => false,
        'variant' => false,
        'initial_fen' => false,
        'moves' => false,
        'depth' => false,
        'nodes' => false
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
        'movetime' => 'movetime',
        'session_id' => 'sessionId',
        'threads' => 'threads',
        'hash' => 'hash',
        'multi_pv' => 'multiPv',
        'variant' => 'variant',
        'initial_fen' => 'initialFen',
        'moves' => 'moves',
        'depth' => 'depth',
        'nodes' => 'nodes'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'movetime' => 'setMovetime',
        'session_id' => 'setSessionId',
        'threads' => 'setThreads',
        'hash' => 'setHash',
        'multi_pv' => 'setMultiPv',
        'variant' => 'setVariant',
        'initial_fen' => 'setInitialFen',
        'moves' => 'setMoves',
        'depth' => 'setDepth',
        'nodes' => 'setNodes'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'movetime' => 'getMovetime',
        'session_id' => 'getSessionId',
        'threads' => 'getThreads',
        'hash' => 'getHash',
        'multi_pv' => 'getMultiPv',
        'variant' => 'getVariant',
        'initial_fen' => 'getInitialFen',
        'moves' => 'getMoves',
        'depth' => 'getDepth',
        'nodes' => 'getNodes'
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
        $this->setIfExists('movetime', $data ?? [], null);
        $this->setIfExists('session_id', $data ?? [], null);
        $this->setIfExists('threads', $data ?? [], null);
        $this->setIfExists('hash', $data ?? [], null);
        $this->setIfExists('multi_pv', $data ?? [], null);
        $this->setIfExists('variant', $data ?? [], null);
        $this->setIfExists('initial_fen', $data ?? [], null);
        $this->setIfExists('moves', $data ?? [], null);
        $this->setIfExists('depth', $data ?? [], null);
        $this->setIfExists('nodes', $data ?? [], null);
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

        if ($this->container['movetime'] === null) {
            $invalidProperties[] = "'movetime' can't be null";
        }
        if (($this->container['movetime'] < 1)) {
            $invalidProperties[] = "invalid value for 'movetime', must be bigger than or equal to 1.";
        }

        if ($this->container['session_id'] === null) {
            $invalidProperties[] = "'session_id' can't be null";
        }
        if ($this->container['threads'] === null) {
            $invalidProperties[] = "'threads' can't be null";
        }
        if (($this->container['threads'] < 1)) {
            $invalidProperties[] = "invalid value for 'threads', must be bigger than or equal to 1.";
        }

        if ($this->container['hash'] === null) {
            $invalidProperties[] = "'hash' can't be null";
        }
        if (($this->container['hash'] < 1)) {
            $invalidProperties[] = "invalid value for 'hash', must be bigger than or equal to 1.";
        }

        if ($this->container['multi_pv'] === null) {
            $invalidProperties[] = "'multi_pv' can't be null";
        }
        if (($this->container['multi_pv'] > 5)) {
            $invalidProperties[] = "invalid value for 'multi_pv', must be smaller than or equal to 5.";
        }

        if (($this->container['multi_pv'] < 1)) {
            $invalidProperties[] = "invalid value for 'multi_pv', must be bigger than or equal to 1.";
        }

        if ($this->container['variant'] === null) {
            $invalidProperties[] = "'variant' can't be null";
        }
        if ($this->container['initial_fen'] === null) {
            $invalidProperties[] = "'initial_fen' can't be null";
        }
        if ($this->container['moves'] === null) {
            $invalidProperties[] = "'moves' can't be null";
        }
        if ($this->container['depth'] === null) {
            $invalidProperties[] = "'depth' can't be null";
        }
        if (($this->container['depth'] < 1)) {
            $invalidProperties[] = "invalid value for 'depth', must be bigger than or equal to 1.";
        }

        if ($this->container['nodes'] === null) {
            $invalidProperties[] = "'nodes' can't be null";
        }
        if (($this->container['nodes'] < 1)) {
            $invalidProperties[] = "invalid value for 'nodes', must be bigger than or equal to 1.";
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
     * Gets movetime
     *
     * @return int
     */
    public function getMovetime()
    {
        return $this->container['movetime'];
    }

    /**
     * Sets movetime
     *
     * @param int $movetime Amount of time to analyse the position, in milliseconds.
     *
     * @return self
     */
    public function setMovetime($movetime)
    {
        if (is_null($movetime)) {
            throw new \InvalidArgumentException('non-nullable movetime cannot be null');
        }

        if (($movetime < 1)) {
            throw new \InvalidArgumentException('invalid value for $movetime when calling ExternalEngineWork., must be bigger than or equal to 1.');
        }

        $this->container['movetime'] = $movetime;

        return $this;
    }

    /**
     * Gets session_id
     *
     * @return string
     */
    public function getSessionId()
    {
        return $this->container['session_id'];
    }

    /**
     * Sets session_id
     *
     * @param string $session_id Arbitary string that identifies the analysis session. Providers may wish to clear the hash table between sessions.
     *
     * @return self
     */
    public function setSessionId($session_id)
    {
        if (is_null($session_id)) {
            throw new \InvalidArgumentException('non-nullable session_id cannot be null');
        }
        $this->container['session_id'] = $session_id;

        return $this;
    }

    /**
     * Gets threads
     *
     * @return int
     */
    public function getThreads()
    {
        return $this->container['threads'];
    }

    /**
     * Sets threads
     *
     * @param int $threads Number of threads to use for analysis.
     *
     * @return self
     */
    public function setThreads($threads)
    {
        if (is_null($threads)) {
            throw new \InvalidArgumentException('non-nullable threads cannot be null');
        }

        if (($threads < 1)) {
            throw new \InvalidArgumentException('invalid value for $threads when calling ExternalEngineWork., must be bigger than or equal to 1.');
        }

        $this->container['threads'] = $threads;

        return $this;
    }

    /**
     * Gets hash
     *
     * @return int
     */
    public function getHash()
    {
        return $this->container['hash'];
    }

    /**
     * Sets hash
     *
     * @param int $hash Hash table size to use for analysis, in MiB.
     *
     * @return self
     */
    public function setHash($hash)
    {
        if (is_null($hash)) {
            throw new \InvalidArgumentException('non-nullable hash cannot be null');
        }

        if (($hash < 1)) {
            throw new \InvalidArgumentException('invalid value for $hash when calling ExternalEngineWork., must be bigger than or equal to 1.');
        }

        $this->container['hash'] = $hash;

        return $this;
    }

    /**
     * Gets multi_pv
     *
     * @return int
     */
    public function getMultiPv()
    {
        return $this->container['multi_pv'];
    }

    /**
     * Sets multi_pv
     *
     * @param int $multi_pv Requested number of principal variations.
     *
     * @return self
     */
    public function setMultiPv($multi_pv)
    {
        if (is_null($multi_pv)) {
            throw new \InvalidArgumentException('non-nullable multi_pv cannot be null');
        }

        if (($multi_pv > 5)) {
            throw new \InvalidArgumentException('invalid value for $multi_pv when calling ExternalEngineWork., must be smaller than or equal to 5.');
        }
        if (($multi_pv < 1)) {
            throw new \InvalidArgumentException('invalid value for $multi_pv when calling ExternalEngineWork., must be bigger than or equal to 1.');
        }

        $this->container['multi_pv'] = $multi_pv;

        return $this;
    }

    /**
     * Gets variant
     *
     * @return \Lichess\Model\UciVariant
     */
    public function getVariant()
    {
        return $this->container['variant'];
    }

    /**
     * Sets variant
     *
     * @param \Lichess\Model\UciVariant $variant variant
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
     * @param string $initial_fen Initial position of the game.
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
     * Gets moves
     *
     * @return string[]
     */
    public function getMoves()
    {
        return $this->container['moves'];
    }

    /**
     * Sets moves
     *
     * @param string[] $moves List of moves played from the initial position, in UCI notation.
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
     * Gets depth
     *
     * @return int
     */
    public function getDepth()
    {
        return $this->container['depth'];
    }

    /**
     * Sets depth
     *
     * @param int $depth Analysis target depth
     *
     * @return self
     */
    public function setDepth($depth)
    {
        if (is_null($depth)) {
            throw new \InvalidArgumentException('non-nullable depth cannot be null');
        }

        if (($depth < 1)) {
            throw new \InvalidArgumentException('invalid value for $depth when calling ExternalEngineWork., must be bigger than or equal to 1.');
        }

        $this->container['depth'] = $depth;

        return $this;
    }

    /**
     * Gets nodes
     *
     * @return int
     */
    public function getNodes()
    {
        return $this->container['nodes'];
    }

    /**
     * Sets nodes
     *
     * @param int $nodes Number of nodes to analyse in the position
     *
     * @return self
     */
    public function setNodes($nodes)
    {
        if (is_null($nodes)) {
            throw new \InvalidArgumentException('non-nullable nodes cannot be null');
        }

        if (($nodes < 1)) {
            throw new \InvalidArgumentException('invalid value for $nodes when calling ExternalEngineWork., must be bigger than or equal to 1.');
        }

        $this->container['nodes'] = $nodes;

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


